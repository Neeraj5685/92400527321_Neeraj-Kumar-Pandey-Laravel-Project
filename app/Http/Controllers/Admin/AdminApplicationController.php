<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BusPass;
use App\Models\BusRoute;
use App\Models\PassApplication;
use App\Models\PassType;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminApplicationController extends Controller
{
    /**
     * Display a paginated, searchable, and filterable list of all applications.
     */
    public function index(Request $request): View
    {
        $search = $request->query('search');
        $status = $request->query('status');
        $routeId = $request->query('route_id');
        $passTypeId = $request->query('pass_type_id');
        $userCategory = $request->query('user_category');
        $fromDate = $request->query('from_date');
        $toDate = $request->query('to_date');

        $query = PassApplication::with(['user', 'busRoute', 'passType', 'busPass', 'reviewer']);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('application_number', 'like', "%{$search}%")
                  ->orWhere('full_name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($uq) use ($search) {
                      $uq->where('email', 'like', "%{$search}%");
                  });
            });
        }

        if ($status && in_array($status, ['pending', 'approved', 'rejected', 'expired'])) {
            $query->where('status', $status);
        }

        if ($userCategory && in_array($userCategory, ['student', 'faculty'])) {
            $query->where('user_category', $userCategory);
        }

        if ($routeId) {
            $query->where('bus_route_id', $routeId);
        }

        if ($passTypeId) {
            $query->where('pass_type_id', $passTypeId);
        }

        if ($fromDate) {
            $query->whereDate('applied_at', '>=', $fromDate);
        }

        if ($toDate) {
            $query->whereDate('applied_at', '<=', $toDate);
        }

        $applications = $query->latest('applied_at')->paginate(10)->withQueryString();

        $routes = BusRoute::all();
        $passTypes = PassType::all();

        return view('admin.applications.index', compact(
            'applications',
            'routes',
            'passTypes',
            'search',
            'status',
            'routeId',
            'passTypeId',
            'userCategory',
            'fromDate',
            'toDate'
        ));
    }

    /**
     * Display application details with verification actions.
     */
    public function show(int $id): View
    {
        $application = PassApplication::with(['user', 'busRoute', 'passType', 'busPass', 'reviewer'])->findOrFail($id);

        return view('admin.applications.show', compact('application'));
    }

    /**
     * Approve an application and generate a unique Bus Pass.
     */
    public function approve(Request $request, int $id): RedirectResponse
    {
        $application = PassApplication::with(['passType', 'busPass'])->findOrFail($id);

        if ($application->status === 'approved' && $application->busPass) {
            return back()->with('warning', 'This application has already been approved and a bus pass is active.');
        }

        $request->validate([
            'valid_from' => 'nullable|date',
        ]);

        $validFrom = $request->filled('valid_from')
            ? Carbon::parse($request->valid_from)
            : ($application->valid_from ?: Carbon::today());

        $durationDays = $application->duration_days ?: ($application->passType ? $application->passType->duration_days : 30);
        $validUntil = $validFrom->copy()->addDays($durationDays);

        DB::transaction(function () use ($application, $validFrom, $validUntil) {
            // Check again inside transaction to prevent race conditions
            if ($application->busPass()->exists()) {
                throw new \Exception('A bus pass already exists for this application.');
            }

            // Generate unique Pass Number e.g. BP-2026-0812
            do {
                $passNumber = 'BP-' . date('Y') . '-' . str_pad((string)mt_rand(1, 9999), 4, '0', STR_PAD_LEFT);
            } while (BusPass::where('pass_number', $passNumber)->exists());

            // Generate secure unique 64-char QR token
            $qrToken = Str::random(64);

            $busPass = BusPass::create([
                'pass_number' => $passNumber,
                'pass_application_id' => $application->id,
                'issued_at' => now(),
                'valid_from' => $validFrom,
                'valid_until' => $validUntil,
                'qr_token' => $qrToken,
                'status' => 'active',
            ]);

            $application->update([
                'status' => 'approved',
                'valid_from' => $validFrom,
                'valid_until' => $validUntil,
                'reviewed_by' => Auth::id(),
                'reviewed_at' => now(),
                'rejection_reason' => null,
            ]);
        });

        return redirect()->route('admin.applications.show', $application->id)
            ->with('success', "Application approved successfully! Digital bus pass has been generated.");
    }

    /**
     * Reject an application with optional reason.
     */
    public function reject(Request $request, int $id): RedirectResponse
    {
        $application = PassApplication::findOrFail($id);

        $request->validate([
            'rejection_reason' => 'nullable|string|max:500',
        ]);

        $rejectionReason = $request->filled('rejection_reason')
            ? trim($request->rejection_reason)
            : 'Application verification requirements were not met.';

        $application->update([
            'status' => 'rejected',
            'rejection_reason' => $rejectionReason,
            'reviewed_by' => Auth::id(),
            'reviewed_at' => now(),
        ]);

        // If a bus pass was previously created, revoke it
        if ($application->busPass) {
            $application->busPass->update(['status' => 'revoked']);
        }

        return redirect()->route('admin.applications.show', $application->id)
            ->with('success', 'Application marked as rejected and status updated.');
    }

    /**
     * Delete an application securely.
     */
    public function destroy(int $id): RedirectResponse
    {
        $application = PassApplication::findOrFail($id);

        if ($application->photograph_path && Storage::disk('public')->exists($application->photograph_path)) {
            Storage::disk('public')->delete($application->photograph_path);
        }
        if ($application->identity_proof_path && Storage::exists($application->identity_proof_path)) {
            Storage::delete($application->identity_proof_path);
        }
        if ($application->id_card_path && Storage::exists($application->id_card_path)) {
            Storage::delete($application->id_card_path);
        }
        if ($application->document_path && Storage::exists($application->document_path)) {
            Storage::delete($application->document_path);
        }

        $appNum = $application->application_number;
        $application->delete();

        return redirect()->route('admin.applications.index')
            ->with('success', "Application record #{$appNum} deleted successfully.");
    }
}
