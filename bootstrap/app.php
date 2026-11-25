<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'admin' => \App\Http\Middleware\AdminMiddleware::class,
            'redirect_admin' => \App\Http\Middleware\RedirectAdminFromFrontend::class,
        ]);
        $middleware->validateCsrfTokens(except: [
            //
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Terjemahkan pesan kesalahan JSON dengan mempertahankan kode status dan nama kolom.
        $exceptions->respond(function (\Symfony\Component\HttpFoundation\Response $response) {
            if ($response instanceof \Illuminate\Http\JsonResponse && $response->getStatusCode() >= 400) {
                $data = $response->getData(true);
                if (is_array($data) && isset($data['message']) && is_string($data['message'])) {
                    $data['message'] = __($data['message']);
                    $response->setData($data);
                }
            }

            return $response;
        });
    })->create();
