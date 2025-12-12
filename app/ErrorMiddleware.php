<?php

namespace App;

use Tempest\Http\Request;
use Tempest\Core\Priority;
use Tempest\Http\Response;
use Tempest\Http\GenericResponse;
use Tempest\Router\HttpMiddleware;
use Tempest\Http\HttpRequestFailed;
use Tempest\Router\HttpMiddlewareCallable;

#[Priority(Priority::EXCEPTION_HANDLING)]
final class ErrorMiddleware implements HttpMiddleware
{
    public function __invoke(Request $request, HttpMiddlewareCallable $next): Response
    {
        try {
            return $next($request);
        } catch (HttpRequestFailed $failure) {
            return new GenericResponse(
                status: $failure->status,
                body: "It's 404!",
            );
        }
    }
}