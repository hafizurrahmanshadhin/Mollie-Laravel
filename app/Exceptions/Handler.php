<?php

namespace App\Exceptions;

use App\Helpers\Helper;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Throwable;

class Handler extends ExceptionHandler {
    /**
     * A list of exception types with their corresponding custom log levels.
     *
     * @var array<class-string<Throwable>, \Psr\Log\LogLevel::*>
     */
    protected $levels = [
        //
    ];

    /**
     * A list of the exception types that are not reported.
     *
     * @var array<int, class-string<Throwable>>
     */
    protected $dontReport = [
        //
    ];

    /**
     * A list of the inputs that are never flashed to the session on validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     */
    public function register(): void {
        $this->reportable(function (Throwable $e) {
            //
        });
    }

    public function render($request, Throwable $e): Response | JsonResponse | RedirectResponse | \Symfony\Component\HttpFoundation\Response
    {
        if ($request->expectsJson()) {
            if ($e instanceof ValidationException) {
                return Helper::jsonErrorResponse($e->getMessage(), 422,$e->errors());
            }

            if ($e instanceof ModelNotFoundException) {
                return Helper::jsonErrorResponse($e->getMessage(), 404);
            }

            if ($e instanceof AuthenticationException) {
                return Helper::jsonErrorResponse( $e->getMessage(), 401);
            }
            if ($e instanceof AuthorizationException) {
                return Helper::jsonErrorResponse( $e->getMessage(), 403);
            }
            // Dynamically determine the status code if available
            $statusCode = method_exists($e, 'getStatusCode') ? $e->getStatusCode() : 500;

            return Helper::jsonErrorResponse($e->getMessage(), $statusCode);
        }else{
            return parent::render($request, $e);
        }
    }
}
