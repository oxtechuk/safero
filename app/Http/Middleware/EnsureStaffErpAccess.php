<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureStaffErpAccess
{
    /**
     * Prevent customer accounts and inactive users from accessing internal ERP routes.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        if (! $user->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors([
                'email' => __('تم تعطيل هذا الحساب. يُرجى مراجعة إدارة النظام.'),
            ]);
        }

        if ($user->isCustomer()) {
            if ($request->expectsJson()) {
                abort(403, __('غير مصرح لحسابات العملاء بالدخول إلى لوحة الإدارة الداخلية.'));
            }

            return redirect()->route('portal.dashboard');
        }

        return $next($request);
    }
}
