<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBusRouteRequest;
use App\Models\BusRoute;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BusRouteController extends Controller
{
    /**
     * Display a listing of bus routes.
     */
    public function index(Request $request): View
    {
        $search = $request->query('search');

        $query = BusRoute::withCount('applications');

        if ($search) {
            $query->where('route_name', 'like', "%{$search}%")
                  ->orWhere('source', 'like', "%{$search}%")
                  ->orWhere('destination', 'like', "%{$search}%");
        }

        $routes = $query->orderBy('route_name')->paginate(10)->withQueryString();

        return view('admin.routes.index', compact('routes', 'search'));
    }

    /**
     * Show the form for creating a new bus route.
     */
    public function create(): View
    {
        return view('admin.routes.create');
    }

    /**
     * Store a newly created bus route in storage.
     */
    public function store(StoreBusRouteRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $validated['source'] = 'Marwadi University';
        $validated['is_active'] = $request->boolean('is_active', true);
        $validated['is_fixed'] = false;

        $route = BusRoute::create($validated);

        return redirect()->route('admin.routes.index')
            ->with('success', "Bus route '{$route->route_name}' added successfully.");
    }

    /**
     * Show the form for editing the specified bus route.
     */
    public function edit(int $id): View
    {
        $route = BusRoute::findOrFail($id);
        return view('admin.routes.edit', compact('route'));
    }

    /**
     * Update the specified bus route in storage.
     */
    public function update(StoreBusRouteRequest $request, int $id): RedirectResponse
    {
        $route = BusRoute::findOrFail($id);
        $validated = $request->validated();
        // Starting point must never change from Marwadi University
        $validated['source'] = 'Marwadi University';
        $validated['is_active'] = $request->boolean('is_active');

        $route->update($validated);

        return redirect()->route('admin.routes.index')
            ->with('success', "Bus route '{$route->route_name}' updated successfully.");
    }

    /**
     * Remove the specified bus route from storage.
     */
    public function destroy(int $id): RedirectResponse
    {
        $route = BusRoute::withCount('applications')->findOrFail($id);

        if ($route->id == 1 || $route->is_fixed) {
            return back()->with('error', "Route 1 (Marwadi University) is a fixed route and cannot be deleted.");
        }

        if ($route->applications_count > 0) {
            return back()->with('error', "Cannot delete route '{$route->route_name}' because it has {$route->applications_count} associated pass application(s). You can deactivate it instead.");
        }

        $name = $route->route_name;
        $route->delete();

        return redirect()->route('admin.routes.index')
            ->with('success', "Bus route '{$name}' deleted successfully.");
    }
}
