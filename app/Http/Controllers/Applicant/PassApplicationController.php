<?php

namespace App\Http\Controllers\Applicant;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePassApplicationRequest;
use App\Http\Requests\UpdatePassApplicationRequest;
use App\Models\BusRoute;
use App\Models\PassApplication;
use App\Models\PassType;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PassApplicationController extends Controller
{
    /**
     * Display a listing of applicant's applications.
     */
    public function index(Request $request): View
    {
        $userId = Auth::id();
        $search = $request->query('search');
        $status = $request->query('status');
        $routeId = $request->query('route_id');
        $passTypeId = $request->query('pass_type_id');

        $query = PassApplication::where('user_id', $userId)
            ->with(['busRoute', 'passType', 'busPass']);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('application_number', 'like', "%{$search}%")
                  ->orWhere('full_name', 'like', "%{$search}%")
                  ->orWhere('purpose', 'like', "%{$search}%");
            });
        }

        if ($status && in_array($status, ['pending', 'approved', 'rejected', 'expired'])) {
            $query->where('status', $status);
        }

        if ($routeId) {
            $query->where('bus_route_id', $routeId);
        }

        if ($passTypeId) {
            $query->where('pass_type_id', $passTypeId);
        }

        $applications = $query->latest('applied_at')->paginate(10)->withQueryString();

        $routes = BusRoute::where('is_active', true)->get();
        $passTypes = PassType::where('is_active', true)->get();

        return view('applicant.applications.index', compact('applications', 'routes', 'passTypes', 'search', 'status', 'routeId', 'passTypeId'));
    }

    /**
     * Show the form for creating a new bus pass application.
     */
    public function create(): View
    {
        $user = Auth::user();
        $userCategory = strtolower($user->user_type ?? 'student');
        $routes = BusRoute::where('is_active', true)->orderBy('route_name')->get();
        $passTypes = PassType::where('is_active', true)
            ->forCategory($userCategory)
            ->orderBy('duration_days')
            ->get();

        return view('applicant.applications.create', compact('user', 'routes', 'passTypes'));
    }

    /**
     * Store a newly created bus pass application in storage.
     */
    public function store(StorePassApplicationRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $user = Auth::user();

        // Enforce user category from authenticated user profile to prevent tampering
        $userCategory = strtolower($user->user_type ?? 'student');
        if (!in_array($userCategory, ['student', 'faculty'])) {
            $userCategory = 'student';
        }

        $route = BusRoute::findOrFail($validated['bus_route_id']);
        $oneDayFare = (float) $route->fare;

        // Resolve pass type and duration days dynamically from database
        $selectedPassType = null;
        if ($request->filled('pass_type_id')) {
            $selectedPassType = PassType::where('is_active', true)
                ->forCategory($userCategory)
                ->find($request->pass_type_id);
        }

        if (!$selectedPassType && $request->filled('duration_days')) {
            $durationDaysInput = (int) $request->duration_days;
            $selectedPassType = PassType::where('is_active', true)
                ->where('duration_days', $durationDaysInput)
                ->forCategory($userCategory)
                ->first();
        }

        if (!$selectedPassType) {
            $selectedPassType = PassType::where('is_active', true)
                ->forCategory($userCategory)
                ->orderBy('duration_days')
                ->first();
        }

        $durationDays = $selectedPassType ? (int)$selectedPassType->duration_days : (int) $request->input('duration_days', 30);
        $passTypeId = $selectedPassType ? $selectedPassType->id : null;

        // Calculate pricing server-side using dynamic category discount
        $pricing = PassApplication::calculatePricing($oneDayFare, $durationDays, $userCategory, $passTypeId);
        if (!$passTypeId && isset($pricing['pass_type_id'])) {
            $passTypeId = $pricing['pass_type_id'];
        }

        if (!$passTypeId) {
            $fallbackPassType = PassType::firstOrCreate(
                ['duration_days' => $durationDays, 'user_type' => $userCategory],
                [
                    'name' => "{$durationDays} Days Pass",
                    'discount_percentage' => $pricing['discount_percentage'],
                    'price' => $pricing['final_amount'],
                    'is_active' => true,
                ]
            );
            $passTypeId = $fallbackPassType->id;
        }

        // Generate unique application number e.g. APP-2026-X8B9Q
        do {
            $appNumber = 'APP-' . date('Y') . '-' . strtoupper(Str::random(5));
        } while (PassApplication::where('application_number', $appNumber)->exists());

        // Handle profile photo upload (public disk for rendering on pass)
        $photoPath = null;
        if ($request->hasFile('photograph')) {
            $photoPath = $request->file('photograph')->store('photos', 'public');
        }

        // Handle identity proof document upload (private disk for security)
        $identityProofPath = null;
        if ($request->hasFile('identity_proof')) {
            $identityProofPath = $request->file('identity_proof')->store('documents');
        } elseif ($request->hasFile('document')) {
            $identityProofPath = $request->file('document')->store('documents');
        }

        // Handle student college ID / faculty employee ID upload (private disk)
        $idCardPath = null;
        if ($request->hasFile('id_card')) {
            $idCardPath = $request->file('id_card')->store('documents');
        }

        $validFrom = Carbon::parse($validated['valid_from']);
        $validUntil = $validFrom->copy()->addDays($durationDays);

        $application = DB::transaction(function () use (
            $user,
            $validated,
            $appNumber,
            $route,
            $passTypeId,
            $userCategory,
            $durationDays,
            $pricing,
            $photoPath,
            $identityProofPath,
            $idCardPath,
            $validFrom,
            $validUntil
        ) {
            return PassApplication::create([
                'application_number' => $appNumber,
                'user_id' => $user->id,
                'bus_route_id' => $route->id,
                'pass_type_id' => $passTypeId,
                'user_category' => $userCategory,
                'duration_days' => $durationDays,
                'one_day_fare' => $pricing['one_day_fare'],
                'base_price' => $pricing['base_price'],
                'discount_percentage' => $pricing['discount_percentage'],
                'discount_amount' => $pricing['discount_amount'],
                'final_amount' => $pricing['final_amount'],
                'full_name' => $validated['full_name'],
                'date_of_birth' => $validated['date_of_birth'] ?? null,
                'gender' => $validated['gender'] ?? null,
                'phone' => $validated['phone'],
                'address' => $validated['address'],
                'photograph_path' => $photoPath,
                'identity_proof_path' => $identityProofPath,
                'document_path' => $identityProofPath,
                'id_card_path' => $idCardPath,
                'purpose' => $validated['purpose'],
                'applied_at' => now(),
                'valid_from' => $validFrom,
                'valid_until' => $validUntil,
                'status' => 'pending',
            ]);
        });

        return redirect()->route('applicant.applications.show', $application->id)
            ->with('success', "Your bus pass application (#{$appNumber}) was submitted successfully! It is now pending administrative verification.");
    }

    /**
     * Display the specified application.
     */
    public function show(int $id): View
    {
        $application = PassApplication::with(['busRoute', 'passType', 'reviewer', 'busPass.renewals'])->findOrFail($id);

        Gate::authorize('view', $application);

        return view('applicant.applications.show', compact('application'));
    }

    /**
     * Show the form for editing the application (only if pending).
     */
    public function edit(int $id): View|RedirectResponse
    {
        $application = PassApplication::findOrFail($id);

        Gate::authorize('update', $application);

        if (!$application->isPending()) {
            return redirect()->route('applicant.applications.show', $id)
                ->with('error', 'Only pending applications can be modified.');
        }

        $user = Auth::user();
        $userCategory = strtolower($user->user_type ?? $application->user_category ?? 'student');
        $routes = BusRoute::where('is_active', true)->orderBy('route_name')->get();
        $passTypes = PassType::where('is_active', true)
            ->forCategory($userCategory)
            ->orderBy('duration_days')
            ->get();

        return view('applicant.applications.edit', compact('application', 'routes', 'passTypes'));
    }

    /**
     * Update the specified application (only if pending).
     */
    public function update(UpdatePassApplicationRequest $request, int $id): RedirectResponse
    {
        $application = PassApplication::findOrFail($id);

        Gate::authorize('update', $application);

        if (!$application->isPending()) {
            return redirect()->route('applicant.applications.show', $id)
                ->with('error', 'Only pending applications can be modified.');
        }

        $validated = $request->validated();
        $user = Auth::user();

        $userCategory = strtolower($user->user_type ?? $application->user_category ?? 'student');
        $route = BusRoute::findOrFail($validated['bus_route_id']);
        $oneDayFare = (float) $route->fare;

        $selectedPassType = null;
        if ($request->filled('pass_type_id')) {
            $selectedPassType = PassType::where('is_active', true)
                ->forCategory($userCategory)
                ->find($request->pass_type_id);
        }

        if (!$selectedPassType && $request->filled('duration_days')) {
            $durationDaysInput = (int) $request->duration_days;
            $selectedPassType = PassType::where('is_active', true)
                ->where('duration_days', $durationDaysInput)
                ->forCategory($userCategory)
                ->first();
        }

        $durationDays = $selectedPassType ? (int)$selectedPassType->duration_days : ($application->duration_days ?: 30);
        $passTypeId = $selectedPassType ? $selectedPassType->id : $application->pass_type_id;

        $pricing = PassApplication::calculatePricing($oneDayFare, $durationDays, $userCategory, $passTypeId);

        $photoPath = $application->photograph_path;
        if ($request->hasFile('photograph')) {
            if ($photoPath && Storage::disk('public')->exists($photoPath)) {
                Storage::disk('public')->delete($photoPath);
            }
            $photoPath = $request->file('photograph')->store('photos', 'public');
        }

        $identityProofPath = $application->effective_identity_proof_path;
        if ($request->hasFile('identity_proof')) {
            if ($identityProofPath && Storage::exists($identityProofPath)) {
                Storage::delete($identityProofPath);
            }
            $identityProofPath = $request->file('identity_proof')->store('documents');
        } elseif ($request->hasFile('document')) {
            if ($identityProofPath && Storage::exists($identityProofPath)) {
                Storage::delete($identityProofPath);
            }
            $identityProofPath = $request->file('document')->store('documents');
        }

        $idCardPath = $application->id_card_path;
        if ($request->hasFile('id_card')) {
            if ($idCardPath && Storage::exists($idCardPath)) {
                Storage::delete($idCardPath);
            }
            $idCardPath = $request->file('id_card')->store('documents');
        }

        $validFrom = Carbon::parse($validated['valid_from']);
        $validUntil = $validFrom->copy()->addDays($durationDays);

        $application->update([
            'bus_route_id' => $route->id,
            'pass_type_id' => $passTypeId,
            'user_category' => $userCategory,
            'duration_days' => $durationDays,
            'one_day_fare' => $pricing['one_day_fare'],
            'base_price' => $pricing['base_price'],
            'discount_percentage' => $pricing['discount_percentage'],
            'discount_amount' => $pricing['discount_amount'],
            'final_amount' => $pricing['final_amount'],
            'full_name' => $validated['full_name'],
            'date_of_birth' => $validated['date_of_birth'] ?? null,
            'gender' => $validated['gender'] ?? null,
            'phone' => $validated['phone'],
            'address' => $validated['address'],
            'photograph_path' => $photoPath,
            'identity_proof_path' => $identityProofPath,
            'document_path' => $identityProofPath,
            'id_card_path' => $idCardPath,
            'purpose' => $validated['purpose'],
            'valid_from' => $validFrom,
            'valid_until' => $validUntil,
        ]);

        return redirect()->route('applicant.applications.show', $application->id)
            ->with('success', 'Application details updated successfully.');
    }

    /**
     * Delete/cancel the specified application (only if pending).
     */
    public function destroy(int $id): RedirectResponse
    {
        $application = PassApplication::findOrFail($id);

        Gate::authorize('delete', $application);

        if (!$application->isPending()) {
            return back()->with('error', 'Cannot delete an application that has already been reviewed or approved.');
        }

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

        $appNumber = $application->application_number;
        $application->delete();

        return redirect()->route('applicant.applications.index')
            ->with('success', "Application #{$appNumber} has been canceled and deleted.");
    }
}
