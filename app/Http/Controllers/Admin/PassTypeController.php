<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePassTypeRequest;
use App\Models\PassType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PassTypeController extends Controller
{
    /**
     * Display a listing of pass types.
     */
    public function index(Request $request): View
    {
        $search = $request->query('search');

        $query = PassType::withCount('applications');

        if ($search) {
            $query->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
        }

        $passTypes = $query->orderBy('duration_days')->paginate(10)->withQueryString();

        return view('admin.pass_types.index', compact('passTypes', 'search'));
    }

    /**
     * Show the form for creating a new pass type.
     */
    public function create(): View
    {
        return view('admin.pass_types.create');
    }

    /**
     * Store a newly created pass type in storage.
     */
    public function store(StorePassTypeRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $validated['is_active'] = $request->boolean('is_active', true);

        if (empty($validated['price'])) {
            $base = 10.00 * (int)$validated['duration_days'];
            $disc = ($base * (float)$validated['discount_percentage']) / 100;
            $validated['price'] = round(max(0, $base - $disc), 2);
        }

        $passType = PassType::create($validated);

        return redirect()->route('admin.pass-types.index')
            ->with('success', "Pass category '{$passType->name}' created successfully.");
    }

    /**
     * Show the form for editing the specified pass type.
     */
    public function edit(int $id): View
    {
        $passType = PassType::findOrFail($id);
        return view('admin.pass_types.edit', compact('passType'));
    }

    /**
     * Update the specified pass type in storage.
     */
    public function update(StorePassTypeRequest $request, int $id): RedirectResponse
    {
        $passType = PassType::findOrFail($id);
        $validated = $request->validated();
        $validated['is_active'] = $request->boolean('is_active');

        if (empty($validated['price'])) {
            $base = 10.00 * (int)$validated['duration_days'];
            $disc = ($base * (float)$validated['discount_percentage']) / 100;
            $validated['price'] = round(max(0, $base - $disc), 2);
        }

        $passType->update($validated);

        return redirect()->route('admin.pass-types.index')
            ->with('success', "Pass category '{$passType->name}' updated successfully.");
    }

    /**
     * Toggle active/inactive status of a pass category.
     */
    public function toggleStatus(int $id): RedirectResponse
    {
        $passType = PassType::findOrFail($id);
        $passType->is_active = !$passType->is_active;
        $passType->save();

        $statusText = $passType->is_active ? 'activated' : 'deactivated';
        return back()->with('success', "Pass category '{$passType->name}' has been {$statusText}.");
    }

    /**
     * Remove the specified pass type from storage.
     */
    public function destroy(int $id): RedirectResponse
    {
        $passType = PassType::withCount('applications')->findOrFail($id);

        if ($passType->applications_count > 0) {
            return back()->with('error', "Cannot delete pass category '{$passType->name}' because it has {$passType->applications_count} associated application(s). You can deactivate it instead to prevent new applications.");
        }

        $name = $passType->name;
        $passType->delete();

        return redirect()->route('admin.pass-types.index')
            ->with('success', "Pass category '{$name}' deleted successfully.");
    }
}
