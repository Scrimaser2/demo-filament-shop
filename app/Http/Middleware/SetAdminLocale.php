<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\App;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class SetAdminLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $previousLocale = App::currentLocale();
        App::setLocale('ru');

        try {
            return $next($request);
        } finally {
            App::setLocale($previousLocale);
        }
    }
}
