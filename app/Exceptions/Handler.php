<?php

namespace App\Exceptions;

use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Validation\ValidationException;
use Laravel\Lumen\Exceptions\Handler as ExceptionHandler;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * A list of the exception types that should not be reported.
     *
     * @var array
     */
    protected $dontReport = [
        AuthorizationException::class,
        HttpException::class,
        ModelNotFoundException::class,
        ValidationException::class,
    ];

    /**
     * Report or log an exception.
     *
     * This is a great spot to send exceptions to Sentry, Bugsnag, etc.
     *
     * @param  \Throwable  $exception
     * @return void
     *
     * @throws \Exception
     */
    public function report(Throwable $exception)
    {
        parent::report($exception);
    }

    /**
     * Render an exception into an HTTP response.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Throwable  $exception
     * @return \Illuminate\Http\Response|\Illuminate\Http\JsonResponse
     *
     * @throws \Throwable
     */
    public function render($request, Throwable $exception)
    {
        if ($exception instanceof UnauthorizedException) {
            return response()->json([
                'error' => $this->getUnauthorizedMessage($request),
            ], 401);
        }

        return parent::render($request, $exception);
    }

    /**
     * Get an accurate unauthorized error message for the current request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return string
     */
    private function getUnauthorizedMessage($request)
    {
        $authorizationHeader = $request->header('Authorization');

        if ($authorizationHeader === null || trim($authorizationHeader) === '') {
            return 'Unauthorized. Authorization token is missing.';
        }

        return 'Unauthorized. Token is invalid or has expired.';
    }
}
