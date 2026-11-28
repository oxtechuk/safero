<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureCustomerPortalAccess
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        if (! $user->isCustomer() || ! $user->customer_id) {
            // If admin or inspector, they can still view or switch to admin apps
            if ($user->isAdmin() || $user->role === 'inspector') {
                return redirect()->route('apps');
            }

            abort(403, __('هذا الحساب غير مرتبط بأي شركة عميل في المنظومة.'));
        }

        if (! $user->is_active) {
            auth()->logout();

            return redirect()->route('login')->withErrors(['email' => __('تم تعطيل هذا الحساب. يُرجى مراجعة إدارة الشركة.')]);
        }

        return $next($request);
    }
}
