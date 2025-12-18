<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class PemohonMiddleware
{
    public function handle($request, Closure $next)
    {
      if (!Auth::guard('pemohon')->check()) {
    abort(403, 'Akses terhad kepada pemohon sahaja.');
}
return $next($request);

}
}
