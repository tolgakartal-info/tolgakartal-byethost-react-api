<?php

namespace App\Providers;

use Dedoc\Scramble\Scramble;
use Dedoc\Scramble\Support\Generator\OpenApi;
use Dedoc\Scramble\Support\Generator\SecurityScheme;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Varsayılan /docs/api rotasını devre dışı bırakır
        Scramble::ignoreDefaultRoutes();
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Schema::defaultStringLength(191);

        // Sadece API dokümantasyonunu görüntüleme izni verir
        Gate::define('viewApiDocs', function ($user = null) {
            return true;
        });

        // Sanctum Bearer token şemasını ortak bir değişkende tanımla
        $addSanctumSecurity = function (OpenApi $openApi) {
            $openApi->secure(
                SecurityScheme::http('bearer', 'Sanctum')
            );
        };

        // v1 API Kaydı ve Sanctum entegrasyonu
        Scramble::registerApi('v1', [
            'api_path' => 'api/v1',
            'info' => [
                'version' => '1.0.0',
            ],
        ])->withDocumentTransformers($addSanctumSecurity);

        // v2 API Kaydı ve Sanctum entegrasyonu
        Scramble::registerApi('v2', [
            'api_path' => 'api/v2',
            'info' => [
                'version' => '2.0.0',
            ],
        ])->withDocumentTransformers($addSanctumSecurity);
    }
}
