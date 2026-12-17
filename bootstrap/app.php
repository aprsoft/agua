<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Route;
use Stancl\Tenancy\Middleware\InitializeTenancyByDomain;
use Stancl\Tenancy\Middleware\PreventAccessFromCentralDomains;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        using: function(){ 
            
            $domains=config('tenancy.central_domains');

            foreach ($domains as $domain) {
                Route::middleware('web')
                ->domain($domain)
                ->group(base_path('routes/central.php'));
            }

                Route::middleware([
                    'web',
                    InitializeTenancyByDomain::class,
                    PreventAccessFromCentralDomains::class,
                ])->group(base_path('routes/tenant.php')); 


            // Solo dominio central para el sitio web
                Route::middleware('web')
                    ->domain(config('tenancy.central_domains')[0])
                    ->group(base_path('routes/web.php'));                  
                
        }
    )        
    
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
