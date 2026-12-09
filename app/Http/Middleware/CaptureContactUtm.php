<?php

namespace App\Http\Middleware;

use App\Services\Leads\ContactUtm;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CaptureContactUtm
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->isMethod('GET')) {
            ContactUtm::capture($request);
        }

        return $next($request);
    }
}
