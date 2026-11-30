<?php

namespace App\Http\Controllers\Applicant;

use App\Http\Controllers\Controller;
use App\Models\BusPass;
use App\Models\BusRoute;
use App\Models\PassRenewal;
use App\Models\PassType;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class BusPassController extends Controller
{
    /**
     * Display the digital bus pass with QR code and print layout.
     */
    public function show(int $id): View
    {
        $busPass = BusPass::with(['application.busRoute', 'application.passType', 'renewals'])
            ->findOrFail($id);

        Gate::authorize('view', $busPass);

        // Keep pass status up to date
        $busPass->syncExpiryStatus();

        // Generate high-resolution SVG QR code encoding the server verification URL
        $verificationUrl = route('verify.pass', ['token' => $busPass->qr_token]);
        $qrCode = QrCode::size(140)
            ->color(15, 23, 42)
            ->backgroundColor(255, 255, 255)
            ->margin(1)
            ->generate($verificationUrl);

        return view('applicant.passes.show', compact('busPass', 'qrCode', 'verificationUrl'));
    }

    /**
     * Show pass renewal request form.
     */
    public function showRenewForm(int $id): View|RedirectResponse
    {
        $busPass = BusPass::with(['application.busRoute', 'application.passType'])
            ->findOrFail($id);

        Gate::authorize('renew', $busPass);

        // Check for pending renewal
        $hasPendingRenewal = PassRenewal::where('bus_pass_id', $busPass->id)
            ->where('status', 'pending')
            ->exists();

        if ($hasPendingRenewal) {
            return redirect()->route('applicant.applications.show', $busPass->pass_application_id)
                ->with('warning', 'A renewal request for this pass is already pending administrator review.');
        }

        $routes = BusRoute::where('is_active', true)->orderBy('route_name')->get();
        $passTypes = PassType::where('is_active', true)->orderBy('duration_days')->get();

        return view('applicant.passes.renew', compact('busPass', 'routes', 'passTypes'));
    }

    /**
     * Submit pass renewal request.
     */
    public function processRenewal(Request $request, int $id): RedirectResponse
    {
        $busPass = BusPass::findOrFail($id);

        Gate::authorize('renew', $busPass);

        $hasPendingRenewal = PassRenewal::where('bus_pass_id', $busPass->id)
            ->where('status', 'pending')
            ->exists();

        if ($hasPendingRenewal) {
            return back()->with('error', 'A renewal request for this pass is already pending.');
        }

        $validated = $request->validate([
            'requested_pass_type_id' => 'required|exists:pass_types,id',
            'requested_route_id' => 'required|exists:bus_routes,id',
            'requested_valid_from' => 'required|date|after_or_equal:today',
        ]);

        PassRenewal::create([
            'bus_pass_id' => $busPass->id,
            'requested_pass_type_id' => $validated['requested_pass_type_id'],
            'requested_route_id' => $validated['requested_route_id'],
            'requested_valid_from' => $validated['requested_valid_from'],
            'status' => 'pending',
        ]);

        return redirect()->route('applicant.applications.show', $busPass->pass_application_id)
            ->with('success', 'Pass renewal request submitted successfully! An administrator will review your renewal.');
    }
}
