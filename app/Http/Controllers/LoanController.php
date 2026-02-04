<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Equipment;
use App\Models\Return_;
use Illuminate\Http\Request;

class LoanController extends Controller
{
    public function request()
    {
        $equipment = Equipment::with('category')
            ->where('status', 'active')
            ->get();

        return view('loans.request', compact('equipment'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'equipment_id' => 'required|exists:equipment,id',
            'quantity' => 'required|integer|min:1',
            'due_date' => 'required|date|after:today',
            'notes' => 'nullable|string',
        ]);

        $equipment = Equipment::find($validated['equipment_id']);

        if ($equipment->available_quantity < $validated['quantity']) {
            return back()->with('error', 'Stok alat tidak cukup.');
        }

        $validated['user_id'] = auth()->id();
        $validated['loan_date'] = today();
        $validated['status'] = 'pending';

        $loan = Loan::create($validated);

        logActivity('create', 'Loan', $loan->id, 'Mengajukan peminjaman alat: ' . $equipment->name);

        return redirect()->route('loans.myloans')->with('success', 'Pengajuan peminjaman berhasil. Menunggu persetujuan admin.');
    }

    public function myLoans()
    {
        $loans = Loan::where('user_id', auth()->id())
            ->with('equipment', 'equipment.category', 'approver')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('loans.my-loans', compact('loans'));
    }

    public function show(Loan $loan)
    {
        $this->authorize('view', $loan);
        $loan->load('user', 'equipment', 'approver', 'returnRecord');

        return view('loans.show', compact('loan'));
    }

    public function pending()
    {
        $loans = Loan::where('status', 'pending')
            ->with('user', 'equipment', 'equipment.category')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('loans.pending', compact('loans'));
    }

    public function approve(Loan $loan)
    {
        if ($loan->status !== 'pending') {
            return back()->with('error', 'Peminjaman ini sudah diproses.');
        }

        $equipment = $loan->equipment;

        if ($equipment->available_quantity < $loan->quantity) {
            return back()->with('error', 'Stok alat tidak cukup untuk disetujui.');
        }

        $loan->update([
            'status' => 'approved',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        logActivity('update', 'Loan', $loan->id, 'Menyetujui peminjaman alat');

        return back()->with('success', 'Peminjaman berhasil disetujui.');
    }

    public function reject(Loan $loan)
    {
        if ($loan->status !== 'pending') {
            return back()->with('error', 'Peminjaman ini sudah diproses.');
        }

        $loan->update([
            'status' => 'rejected',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        logActivity('update', 'Loan', $loan->id, 'Menolak peminjaman alat');

        return back()->with('success', 'Peminjaman ditolak.');
    }

    public function deliver(Loan $loan)
    {
        if ($loan->status !== 'approved') {
            return back()->with('error', 'Hanya peminjaman yang disetujui yang dapat diserahkan.');
        }

        // Kurangi stok alat
        $equipment = $loan->equipment;
        $equipment->update([
            'available_quantity' => $equipment->available_quantity - $loan->quantity,
        ]);

        $loan->update(['status' => 'borrowed']);

        logActivity('update', 'Loan', $loan->id, 'Menyerahkan alat peminjaman');

        return back()->with('success', 'Alat berhasil diserahkan.');
    }
}
