<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Return_;
use Illuminate\Http\Request;

class ReturnController extends Controller
{
    public function returnForm()
    {
        $loans = Loan::where('user_id', auth()->id())
            ->where('status', 'borrowed')
            ->with('equipment')
            ->get();

        return view('returns.return-form', compact('loans'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'loan_id' => 'required|exists:loans,id',
            'quantity_returned' => 'required|integer|min:0',
            'quantity_damaged' => 'required|integer|min:0',
            'condition_percentage' => 'nullable|numeric|between:0,100',
            'notes' => 'nullable|string',
        ]);

        $loan = Loan::find($validated['loan_id']);

        if ($loan->user_id !== auth()->id()) {
            return back()->with('error', 'Anda tidak memiliki akses ke peminjaman ini.');
        }

        if ($loan->status !== 'borrowed') {
            return back()->with('error', 'Peminjaman ini tidak sedang dipinjam.');
        }

        if ($validated['quantity_returned'] + $validated['quantity_damaged'] !== $loan->quantity) {
            return back()->with('error', 'Jumlah alat yang dikembalikan + rusak harus sama dengan jumlah peminjaman.');
        }

        $return = Return_::create([
            'loan_id' => $validated['loan_id'],
            'return_date' => today(),
            'quantity_returned' => $validated['quantity_returned'],
            'quantity_damaged' => $validated['quantity_damaged'],
            'condition_percentage' => $validated['condition_percentage'],
            'notes' => $validated['notes'],
        ]);

        logActivity('create', 'Return', $return->id, 'Mengajukan pengembalian alat');

        return redirect()->route('loans.myloans')->with('success', 'Pengembalian alat berhasil diajukan. Menunggu verifikasi.');
    }

    public function monitor()
    {
        $returns = Return_::with('loan', 'loan.user', 'loan.equipment')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('returns.monitor', compact('returns'));
    }

    public function receiveForm(Return_ $return)
    {
        $return->load('loan', 'loan.equipment');
        return view('returns.receive-form', compact('return'));
    }

    public function receive(Request $request, Return_ $return)
    {
        $validated = $request->validate([
            'condition_percentage' => 'nullable|numeric|between:0,100',
            'condition_notes' => 'nullable|string',
        ]);

        $loan = $return->loan;

        // Kembalikan stok alat
        $equipment = $loan->equipment;
        $equipment->update([
            'available_quantity' => $equipment->available_quantity + $return->quantity_returned,
            'condition_percentage' => $validated['condition_percentage'] ?? $equipment->condition_percentage,
        ]);

        // Update return record
        $return->update([
            'received_by' => auth()->id(),
            'received_at' => now(),
            'condition_notes' => $validated['condition_notes'],
            'condition_percentage' => $validated['condition_percentage'],
        ]);

        // Update loan status
        $loan->update([
            'status' => 'returned',
            'return_date' => today(),
        ]);

        logActivity('update', 'Return', $return->id, 'Menerima pengembalian alat');

        return redirect()->route('returns.monitor')->with('success', 'Pengembalian alat berhasil diverifikasi.');
    }
}
