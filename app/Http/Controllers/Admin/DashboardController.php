<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BusPass;
use App\Models\BusRoute;
use App\Models\PassApplication;
use App\Models\PassRenewal;
use App\Models\PassType;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the Administrator Dashboard.
     */
    public function index(): View
    {
        // First sync expiry for active passes past their expiration date
        $allActivePasses = BusPass::where('status', 'active')->get();
        foreach ($allActivePasses as $pass) {
            $pass->syncExpiryStatus();
        }

        $totalApplicants = User::where('role', 'applicant')->count();
        $totalApplications = PassApplication::count();
        $pendingApplications = PassApplication::where('status', 'pending')->count();
        $approvedApplications = PassApplication::where('status', 'approved')->count();
        $rejectedApplications = PassApplication::where('status', 'rejected')->count();

        $activePasses = BusPass::where('status', 'active')->count();
        $expiredPasses = BusPass::where('status', 'expired')->count();

        // Expiring in next 7 days
        $expiringSoon = BusPass::where('status', 'active')
            ->whereBetween('valid_until', [Carbon::today(), Carbon::today()->addDays(7)])
            ->count();

        // Pending renewals
        $pendingRenewals = PassRenewal::where('status', 'pending')->count();

        // Total routes and pass types
        $totalRoutes = BusRoute::count();
        $totalPassTypes = PassType::count();

        // Recent 6 applications
        $recentApplications = PassApplication::with(['user', 'busRoute', 'passType', 'busPass'])
            ->latest('applied_at')
            ->take(6)
            ->get();

        return view('admin.dashboard', compact(
            'totalApplicants',
            'totalApplications',
            'pendingApplications',
            'approvedApplications',
            'rejectedApplications',
            'activePasses',
            'expiredPasses',
            'expiringSoon',
            'pendingRenewals',
            'totalRoutes',
            'totalPassTypes',
            'recentApplications'
        ));
    }
}
