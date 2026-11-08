<?php

namespace App\Exceptions;

   use Illuminate\Auth\Access\AuthorizationException;
   use Illuminate\Database\Eloquent\ModelNotFoundException;
   use Illuminate\Validation\ValidationException;
   use Laravel\Lumen\Exceptions\Handler as ExceptionHandler;
   use Symfony\Component\HttpKernel\Exception\HttpException;
   use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
   use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
   use Throwable;

   class Handler extends ExceptionHandler
   {
       protected $dontReport = [
           AuthorizationException::class,
           HttpException::class,
           ModelNotFoundException::class,
           ValidationException::class,
       ];

       public function report(Throwable $exception)
       {
           parent::report($exception);
       }

       public function render($request, Throwable $exception)
       {
           // kalau APP_DEBUG=true, tampilkan error bawaan Lumen
           if (env('APP_DEBUG')) {
               return parent::render($request, $exception);
           }

           $status = 500;
           $message = 'HTTP_INTERNAL_SERVER_ERROR';

           if ($exception instanceof MethodNotAllowedHttpException) {
               $status = 405;
               $message = 'HTTP_METHOD_NOT_ALLOWED';
           } elseif ($exception instanceof NotFoundHttpException) {
               $status = 404;
               $message = 'HTTP_NOT_FOUND';
           } elseif ($exception instanceof ModelNotFoundException) {
               $status = 404;
               $message = 'HTTP_NOT_FOUND';
           } elseif ($exception instanceof AuthorizationException) {
               $status = 403;
               $message = 'HTTP_FORBIDDEN';
           } elseif ($exception instanceof ValidationException) {
               $status = 400;
               $message = 'HTTP_BAD_REQUEST';
           }

           return response()->json([
               'success' => false,
               'status' => $status,
               'message' => $message
           ], $status);
       }
   }