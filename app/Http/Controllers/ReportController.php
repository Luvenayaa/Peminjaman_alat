<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Equipment;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function loans(Request $request)
    {
        $query = Loan::with('user', 'equipment', 'approver');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('from_date')) {
            $query->whereDate('loan_date', '>=', $request->from_date);
        }

        if ($request->filled('to_date')) {
            $query->whereDate('loan_date', '<=', $request->to_date);
        }

        $loans = $query->orderBy('loan_date', 'desc')->paginate(20);

        return view('reports.loans', compact('loans'));
    }

    public function loansExport(Request $request)
    {
        $query = Loan::with('user', 'equipment');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('from_date')) {
            $query->whereDate('loan_date', '>=', $request->from_date);
        }

        if ($request->filled('to_date')) {
            $query->whereDate('loan_date', '<=', $request->to_date);
        }

        $loans = $query->orderBy('loan_date', 'desc')->get();

        $csv = "No,Peminjam,Email,Alat,Kategori,Jumlah,Tanggal Peminjaman,Batas Pengembalian,Status,Tanggal Pengembalian\n";

        foreach ($loans as $index => $loan) {
            $csv .= ($index + 1) . ",";
            $csv .= $loan->user->name . ",";
            $csv .= $loan->user->email . ",";
            $csv .= $loan->equipment->name . ",";
            $csv .= $loan->equipment->category->name . ",";
            $csv .= $loan->quantity . ",";
            $csv .= $loan->loan_date->format('d-m-Y') . ",";
            $csv .= $loan->due_date->format('d-m-Y') . ",";
            $csv .= $this->getStatusBadge($loan->status) . ",";
            $csv .= ($loan->return_date ? $loan->return_date->format('d-m-Y') : '-') . "\n";
        }

        return response($csv)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', 'attachment; filename="laporan_peminjaman_' . now()->format('Y-m-d') . '.csv"');
    }

    public function equipment()
    {
        $equipment = Equipment::with('category')
            ->get()
            ->map(function ($item) {
                $item->borrowed_count = $item->loans()->where('status', 'borrowed')->count();
                return $item;
            });

        return view('reports.equipment', compact('equipment'));
    }

    private function getStatusBadge($status)
    {
        return match($status) {
            'pending' => 'Pending',
            'approved' => 'Disetujui',
            'rejected' => 'Ditolak',
            'borrowed' => 'Dipinjam',
            'returned' => 'Dikembalikan',
            default => $status,
        };
    }
}
