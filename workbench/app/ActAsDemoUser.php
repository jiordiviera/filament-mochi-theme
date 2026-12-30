<?php

declare(strict_types=1);

namespace Workbench\App;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Signs in a made-up user: the demo has no database. */
final class ActAsDemoUser
{
    public function handle(Request $request, Closure $next): Response
    {
        auth()->setUser(new DemoUser(['id' => 1, 'name' => 'Ada Martin']));

        return $next($request);
    }
}
