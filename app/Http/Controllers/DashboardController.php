<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use App\Models\Loan;
use App\Models\Return_;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->isAdmin() || $user->isStaff()) {
            // Admin/Staff Dashboard
            $stats = [
                'total_users' => User::count(),
                'total_equipment' => Equipment::count(),
                'pending_loans' => Loan::where('status', 'pending')->count(),
                'borrowed_equipment' => Loan::where('status', 'borrowed')->count(),
                'overdue_loans' => Loan::where('due_date', '<', today())
                    ->whereIn('status', ['borrowed', 'approved'])
                    ->count(),
            ];

            $recentLoans = Loan::with('user', 'equipment')
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get();

            $pendingLoans = Loan::with('user', 'equipment')
                ->where('status', 'pending')
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get();

            return view('dashboard.admin', compact('stats', 'recentLoans', 'pendingLoans'));
        } else {
            // User Dashboard
            $myLoans = Loan::where('user_id', $user->id)
                ->with('equipment', 'equipment.category')
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get();

            $activeLoans = Loan::where('user_id', $user->id)
                ->whereIn('status', ['approved', 'borrowed'])
                ->with('equipment')
                ->get();

            $stats = [
                'total_requests' => Loan::where('user_id', $user->id)->count(),
                'pending_requests' => Loan::where('user_id', $user->id)->where('status', 'pending')->count(),
                'active_loans' => $activeLoans->count(),
                'overdue_loans' => $activeLoans->filter(function ($loan) {
                    return $loan->isOverdue();
                })->count(),
            ];

            return view('dashboard.user', compact('stats', 'myLoans', 'activeLoans'));
        }
    }
}
