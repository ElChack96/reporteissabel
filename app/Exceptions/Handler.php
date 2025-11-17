<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\Request;

use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\UnauthorizedHttpException;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Throwable;

class Handler extends ExceptionHandler
{

    public function render($request, Throwable $exception)
    {
        if (!$request->ajax()) {
            if ($exception instanceof BadRequestHttpException) {
                return response()->view('errors.400', [], 400);
            }

            if ($exception instanceof UnauthorizedHttpException) {
                return response()->view('errors.401', [], 401);
            }

            if ($exception instanceof AccessDeniedHttpException) {
                return response()->view('errors.403', [], 403);
            }

            if ($exception instanceof NotFoundHttpException) {
                return response()->view('errors.404', [], 404);
            }

            if ($exception instanceof HttpException && $exception->getStatusCode() == 500) {
                return response()->view('errors.500', [], 500);
            }
        }

        return parent::render($request, $exception);
    }

    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     */
    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            //
        });
    }
}
