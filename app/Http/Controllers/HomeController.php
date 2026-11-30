<?php

namespace App\Http\Controllers;

use App\Models\BusPass;
use App\Models\BusRoute;
use App\Models\PassType;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Public Landing Page.
     */
    public function index(): View
    {
        $activeRoutesCount = BusRoute::where('is_active', true)->count();
        $activePassTypesCount = PassType::where('is_active', true)->count();
        $activePassesCount = BusPass::where('status', 'active')->count();

        $featuredRoutes = BusRoute::where('is_active', true)->take(4)->get();
        $passTypes = PassType::where('is_active', true)->orderBy('duration_days')->get();

        return view('pages.welcome', compact('activeRoutesCount', 'activePassTypesCount', 'activePassesCount', 'featuredRoutes', 'passTypes'));
    }

    /**
     * How Our Bus Pass Portal Works (About Page).
     */
    public function about(): View
    {
        $admin = User::where('role', 'admin')->first();
        return view('pages.about', compact('admin'));
    }

    /**
     * Browse available bus routes and pass categories.
     */
    public function routesAndTypes(Request $request): View
    {
        $search = $request->query('search');

        $routesQuery = BusRoute::where('is_active', true);
        if ($search) {
            $routesQuery->where(function ($q) use ($search) {
                $q->where('route_name', 'like', "%{$search}%")
                  ->orWhere('source', 'like', "%{$search}%")
                  ->orWhere('destination', 'like', "%{$search}%");
            });
        }
        $routes = $routesQuery->orderBy('route_name')->get();

        $passTypes = PassType::where('is_active', true)->orderBy('duration_days')->get();

        return view('pages.routes_and_types', compact('routes', 'passTypes', 'search'));
    }

    /**
     * Server-side verification for digital bus passes.
     * Accessible by QR code or direct verification token link.
     */
    public function verifyPass(string $token): View
    {
        $busPass = BusPass::where('qr_token', $token)
            ->with(['application.busRoute', 'application.passType'])
            ->first();

        if ($busPass) {
            // Automatically sync expiry status if pass validity date has lapsed
            $busPass->syncExpiryStatus();
        }

        return view('pages.verify_pass', compact('busPass', 'token'));
    }
}
