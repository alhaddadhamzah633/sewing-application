<?php

namespace App\Http\Middleware;

use Closure;

class CheckPermission
{
    public function handle($request, Closure $next, ...$permissions)
    {
        $user = $request->user();
        if (!$user) abort(401);

        // مرّر صلاحية واحدة أو أكثر في الراوت
        if (!$user->hasAny($permissions)) {
            abort(403, 'ليس لديك الصلاحية اللازمة');
        }
        return $next($request);
    }
}
