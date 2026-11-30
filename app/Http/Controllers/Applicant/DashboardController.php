<?php

namespace App\Http\Controllers\Applicant;

use App\Http\Controllers\Controller;
use App\Models\BusPass;
use App\Models\PassApplication;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Applicant Dashboard.
     */
    public function index(): View
    {
        $userId = Auth::id();

        // Sync expiry status for any active passes owned by this applicant
        $userPasses = BusPass::whereHas('application', function ($q) use ($userId) {
            $q->where('user_id', $userId);
        })->get();

        foreach ($userPasses as $p) {
            $p->syncExpiryStatus();
        }

        $totalApplications = PassApplication::where('user_id', $userId)->count();
        $pendingCount = PassApplication::where('user_id', $userId)->where('status', 'pending')->count();
        $approvedCount = PassApplication::where('user_id', $userId)->where('status', 'approved')->count();
        $expiredCount = PassApplication::where('user_id', $userId)->where('status', 'expired')->count();

        // Get latest active bus pass if any
        $activePass = BusPass::whereHas('application', function ($q) use ($userId) {
            $q->where('user_id', $userId);
        })
        ->where('status', 'active')
        ->with(['application.busRoute', 'application.passType'])
        ->latest('issued_at')
        ->first();

        // Recent applications
        $recentApplications = PassApplication::where('user_id', $userId)
            ->with(['busRoute', 'passType', 'busPass'])
            ->latest('applied_at')
            ->take(5)
            ->get();

        return view('applicant.dashboard', compact(
            'totalApplications',
            'pendingCount',
            'approvedCount',
            'expiredCount',
            'activePass',
            'recentApplications'
        ));
    }
}
