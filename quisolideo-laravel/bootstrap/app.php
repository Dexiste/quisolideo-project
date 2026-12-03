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
        // Vercel termine le TLS en amont : on fait confiance aux en-têtes
        // X-Forwarded-* pour que Laravel génère bien des URLs en https.
        $middleware->trustProxies(at: '*');

        // Négociation Markdown, en-têtes Link et découverte pour les agents.
        $middleware->web(append: [
            \App\Http\Middleware\AgentDiscovery::class,
        ]);

        // Le point d'entrée MCP est appelé par des clients non navigateur :
        // il n'y a ni session ni jeton CSRF à valider.
        $middleware->validateCsrfTokens(except: [
            'mcp',
            'mcp/*',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
