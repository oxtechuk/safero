<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdminAccess
{
    /**
     * Restrict route access strictly to active system administrators.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || ! $user->is_active || $user->isCustomer() || ! $user->isAdmin()) {
            abort(403, __('عذراً، هذه الصفحة مخصصة لمدير النظام (Admin) فقط.'));
        }

        return $next($request);
    }
}
