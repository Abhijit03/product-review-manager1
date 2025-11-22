<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Services\SpamDetectionService;

class SpamFilter
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->has('body')) {
            $isSpam = SpamDetectionService::isSpam($request->input('body'), [
                'ip' => $request->ip(),
                'email' => $request->input('author_email')
            ]);
            if ($isSpam) {
                $request->merge(['detected_spam' => true]);
            }
        }
        return $next($request);
    }
}
