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
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class AdminPassController extends Controller
{
    /**
     * Display all bus pass records (Searchable, filterable, paginated).
     */
    public function index(Request $request): View
    {
        $search = $request->query('search');
        $status = $request->query('status');
        $routeId = $request->query('route_id');
        $passTypeId = $request->query('pass_type_id');

        // Automatically sync expiry status for active passes past their validity date
        $allActive = BusPass::where('status', 'active')->get();
        foreach ($allActive as $p) {
            $p->syncExpiryStatus();
        }

        $query = BusPass::with(['application.user', 'application.busRoute', 'application.passType']);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('pass_number', 'like', "%{$search}%")
                  ->orWhereHas('application', function ($appQ) use ($search) {
                      $appQ->where('full_name', 'like', "%{$search}%")
                           ->orWhere('phone', 'like', "%{$search}%")
                           ->orWhere('application_number', 'like', "%{$search}%")
                           ->orWhereHas('user', function ($uQ) use ($search) {
                               $uQ->where('email', 'like', "%{$search}%");
                           });
                  });
            });
        }

        if ($status && in_array($status, ['active', 'expired', 'revoked'])) {
            $query->where('status', $status);
        }

        if ($routeId) {
            $query->whereHas('application', function ($appQ) use ($routeId) {
                $appQ->where('bus_route_id', $routeId);
            });
        }

        if ($passTypeId) {
            $query->whereHas('application', function ($appQ) use ($passTypeId) {
                $appQ->where('pass_type_id', $passTypeId);
            });
        }

        $passes = $query->latest('issued_at')->paginate(10)->withQueryString();

        $routes = BusRoute::all();
        $passTypes = PassType::all();

        return view('admin.passes.index', compact('passes', 'routes', 'passTypes', 'search', 'status', 'routeId', 'passTypeId'));
    }

    /**
     * Show form to add/issue a new bus pass manually by administrator.
     */
    public function create(): View
    {
        $routes = BusRoute::where('is_active', true)->orderBy('route_name')->get();
        $passTypes = PassType::where('is_active', true)->orderBy('duration_days')->get();
        $applicants = User::where('role', 'applicant')->orderBy('name')->get();

        return view('admin.passes.create', compact('routes', 'passTypes', 'applicants'));
    }

    /**
     * Store newly created bus pass and associated application record.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'applicant_type' => 'required|in:existing,new',
            'user_id' => 'required_if:applicant_type,existing|nullable|exists:users,id',
            'new_name' => 'required_if:applicant_type,new|nullable|string|max:100',
            'new_email' => 'required_if:applicant_type,new|nullable|email|unique:users,email',
            'phone' => 'required|string|min:8|max:20',
            'address' => 'required|string|max:500',
            'bus_route_id' => 'required|exists:bus_routes,id',
            'pass_type_id' => 'required|exists:pass_types,id',
            'valid_from' => 'required|date',
            'purpose' => 'required|string|max:100',
            'photograph' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $route = BusRoute::findOrFail($validated['bus_route_id']);
        $passType = PassType::findOrFail($validated['pass_type_id']);
        $validFrom = Carbon::parse($validated['valid_from']);
        $validUntil = $validFrom->copy()->addDays($passType->duration_days);

        $busPass = DB::transaction(function () use ($request, $validated, $route, $passType, $validFrom, $validUntil) {
            if ($validated['applicant_type'] === 'new') {
                $userCategory = in_array($passType->user_type, ['student', 'faculty']) ? $passType->user_type : 'student';
                $user = User::create([
                    'name' => $validated['new_name'],
                    'email' => $validated['new_email'],
                    'phone' => $validated['phone'],
                    'user_type' => $userCategory,
                    'password' => Hash::make('password123'),
                    'role' => 'applicant',
                ]);
            } else {
                $user = User::findOrFail($validated['user_id']);
                $userCategory = strtolower($user->user_type ?? (in_array($passType->user_type, ['student', 'faculty']) ? $passType->user_type : 'student'));
            }

            $pricing = PassApplication::calculatePricing((float) $route->fare, (int) $passType->duration_days, $userCategory, $passType->id);

            $photoPath = null;
            if ($request->hasFile('photograph')) {
                $photoPath = $request->file('photograph')->store('photos', 'public');
            }

            do {
                $appNumber = 'APP-' . date('Y') . '-' . strtoupper(Str::random(5));
            } while (PassApplication::where('application_number', $appNumber)->exists());

            $application = PassApplication::create([
                'application_number' => $appNumber,
                'user_id' => $user->id,
                'bus_route_id' => $validated['bus_route_id'],
                'pass_type_id' => $validated['pass_type_id'],
                'user_category' => $userCategory,
                'duration_days' => $passType->duration_days,
                'one_day_fare' => $pricing['one_day_fare'],
                'base_price' => $pricing['base_price'],
                'discount_percentage' => $pricing['discount_percentage'],
                'discount_amount' => $pricing['discount_amount'],
                'final_amount' => $pricing['final_amount'],
                'full_name' => $user->name,
                'phone' => $validated['phone'],
                'address' => $validated['address'],
                'photograph_path' => $photoPath,
                'purpose' => $validated['purpose'],
                'applied_at' => now(),
                'valid_from' => $validFrom,
                'valid_until' => $validUntil,
                'status' => 'approved',
                'reviewed_by' => Auth::id(),
                'reviewed_at' => now(),
            ]);

            do {
                $passNumber = 'BP-' . date('Y') . '-' . str_pad((string)mt_rand(1, 9999), 4, '0', STR_PAD_LEFT);
            } while (BusPass::where('pass_number', $passNumber)->exists());

            return BusPass::create([
                'pass_number' => $passNumber,
                'pass_application_id' => $application->id,
                'issued_at' => now(),
                'valid_from' => $validFrom,
                'valid_until' => $validUntil,
                'qr_token' => Str::random(64),
                'status' => 'active',
            ]);
        });

        return redirect()->route('admin.passes.show', $busPass->id)
            ->with('success', "Bus Pass #{$busPass->pass_number} created and issued successfully.");
    }

    /**
     * View bus pass details and print pass card.
     */
    public function show(int $id): View
    {
        $busPass = BusPass::with(['application.user', 'application.busRoute', 'application.passType', 'renewals'])
            ->findOrFail($id);

        $busPass->syncExpiryStatus();

        $verificationUrl = route('verify.pass', ['token' => $busPass->qr_token]);
        $qrCode = QrCode::size(140)
            ->color(15, 23, 42)
            ->backgroundColor(255, 255, 255)
            ->margin(1)
            ->generate($verificationUrl);

        return view('admin.passes.show', compact('busPass', 'qrCode', 'verificationUrl'));
    }

    /**
     * Show form to edit an existing bus pass.
     */
    public function edit(int $id): View
    {
        $busPass = BusPass::with(['application.busRoute', 'application.passType'])->findOrFail($id);
        $routes = BusRoute::all();
        $passTypes = PassType::all();

        return view('admin.passes.edit', compact('busPass', 'routes', 'passTypes'));
    }

    /**
     * Update bus pass and linked application details.
     */
    public function update(Request $request, int $id): RedirectResponse
    {
        $busPass = BusPass::with('application')->findOrFail($id);

        $validated = $request->validate([
            'full_name' => 'required|string|max:150',
            'phone' => 'required|string|min:8|max:20',
            'address' => 'required|string|max:500',
            'bus_route_id' => 'required|exists:bus_routes,id',
            'pass_type_id' => 'required|exists:pass_types,id',
            'valid_from' => 'required|date',
            'valid_until' => 'required|date|after_or_equal:valid_from',
            'status' => 'required|in:active,expired,revoked',
        ]);

        DB::transaction(function () use ($busPass, $validated) {
            $busPass->update([
                'valid_from' => $validated['valid_from'],
                'valid_until' => $validated['valid_until'],
                'status' => $validated['status'],
            ]);

            if ($busPass->application) {
                $busPass->application->update([
                    'full_name' => $validated['full_name'],
                    'phone' => $validated['phone'],
                    'address' => $validated['address'],
                    'bus_route_id' => $validated['bus_route_id'],
                    'pass_type_id' => $validated['pass_type_id'],
                    'valid_from' => $validated['valid_from'],
                    'valid_until' => $validated['valid_until'],
                    'status' => $validated['status'] === 'active' ? 'approved' : $validated['status'],
                ]);
            }
        });

        return redirect()->route('admin.passes.show', $busPass->id)
            ->with('success', "Bus pass #{$busPass->pass_number} updated successfully.");
    }

    /**
     * Delete a bus pass record after confirmation.
     */
    public function destroy(int $id): RedirectResponse
    {
        $busPass = BusPass::findOrFail($id);
        $passNumber = $busPass->pass_number;

        $busPass->delete();

        return redirect()->route('admin.passes.index')
            ->with('success', "Bus pass #{$passNumber} has been permanently deleted.");
    }

    /**
     * Display expired passes and passes expiring in the next 7 days.
     */
    public function expired(Request $request): View
    {
        // First sync expiry status
        $allActive = BusPass::where('status', 'active')->get();
        foreach ($allActive as $p) {
            $p->syncExpiryStatus();
        }

        $tab = $request->query('tab', 'expired');

        $expiredPasses = BusPass::where('status', 'expired')
            ->with(['application.busRoute', 'application.passType'])
            ->latest('valid_until')
            ->paginate(10, ['*'], 'expired_page');

        $upcomingExpirations = BusPass::where('status', 'active')
            ->whereBetween('valid_until', [Carbon::today(), Carbon::today()->addDays(7)])
            ->with(['application.busRoute', 'application.passType'])
            ->orderBy('valid_until')
            ->paginate(10, ['*'], 'upcoming_page');

        return view('admin.passes.expired', compact('expiredPasses', 'upcomingExpirations', 'tab'));
    }

    /**
     * Display pass renewal requests.
     */
    public function renewals(): View
    {
        $renewals = PassRenewal::with(['busPass.application', 'requestedPassType', 'requestedRoute', 'reviewer'])
            ->latest('created_at')
            ->paginate(15);

        return view('admin.passes.renewals', compact('renewals'));
    }

    /**
     * Approve a pass renewal request.
     */
    public function approveRenewal(Request $request, int $id): RedirectResponse
    {
        $renewal = PassRenewal::with(['busPass.application', 'requestedPassType', 'requestedRoute'])->findOrFail($id);

        if ($renewal->status !== 'pending') {
            return back()->with('error', 'This renewal request has already been processed.');
        }

        DB::transaction(function () use ($renewal) {
            $busPass = $renewal->busPass;
            $passType = $renewal->requestedPassType;

            $validFrom = $renewal->requested_valid_from ?: Carbon::today();
            $validUntil = Carbon::parse($validFrom)->addDays($passType->duration_days);

            $busPass->update([
                'valid_from' => $validFrom,
                'valid_until' => $validUntil,
                'status' => 'active',
            ]);

            if ($busPass->application) {
                $busPass->application->update([
                    'bus_route_id' => $renewal->requested_route_id,
                    'pass_type_id' => $renewal->requested_pass_type_id,
                    'valid_from' => $validFrom,
                    'valid_until' => $validUntil,
                    'status' => 'approved',
                ]);
            }

            $renewal->update([
                'status' => 'approved',
                'reviewed_by' => Auth::id(),
                'reviewed_at' => now(),
            ]);
        });

        return back()->with('success', "Renewal approved! Pass #{$renewal->busPass->pass_number} is now renewed and active.");
    }

    /**
     * Reject a pass renewal request.
     */
    public function rejectRenewal(Request $request, int $id): RedirectResponse
    {
        $renewal = PassRenewal::findOrFail($id);

        $request->validate([
            'rejection_reason' => 'required|string|min:5|max:500',
        ]);

        $renewal->update([
            'status' => 'rejected',
            'rejection_reason' => $request->rejection_reason,
            'reviewed_by' => Auth::id(),
            'reviewed_at' => now(),
        ]);

        return back()->with('success', 'Pass renewal request has been rejected.');
    }
}
