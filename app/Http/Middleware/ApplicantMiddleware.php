<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class ApplicantMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Please log in to continue.');
        }

        // If an admin navigates to applicant dashboard, redirect to admin dashboard unless they have an applicant account
        if (Auth::user()->isAdmin() && !$request->is('documents/*')) {
            return redirect()->route('admin.dashboard');
        }

        return $next($request);
    }
}
