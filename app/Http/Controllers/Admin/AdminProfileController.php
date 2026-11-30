<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AdminProfileController extends Controller
{
    /**
     * Show administrator profile.
     */
    public function show(): View
    {
        $admin = Auth::user();
        return view('admin.profile', compact('admin'));
    }

    /**
     * Update administrator profile.
     */
    public function update(Request $request): RedirectResponse
    {
        /** @var \App\Models\User $admin */
        $admin = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'phone' => 'nullable|string|min:8|max:20',
            'current_password' => 'nullable|required_with:new_password',
            'new_password' => 'nullable|min:8|confirmed',
        ]);

        if (!empty($validated['new_password'])) {
            if (!Hash::check($validated['current_password'], $admin->password)) {
                return back()->withErrors(['current_password' => 'The provided current password is incorrect.']);
            }
            $admin->password = Hash::make($validated['new_password']);
        }

        $admin->name = $validated['name'];
        $admin->phone = $validated['phone'];
        $admin->save();

        return back()->with('success', 'Administrator profile updated successfully.');
    }
}
