<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    public function handle($request, Closure $next)
    {
      if (!Auth::guard('admin')->check()) {
    abort(403, 'Akses terhad kepada admin sahaja.');
}
return $next($request);

}
}
