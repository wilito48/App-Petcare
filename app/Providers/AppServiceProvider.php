<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
// AGREGA ESTAS:
use App\Models\Company;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Storage;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        // Obtener company data UNA VEZ con caché
        $company = \Cache::remember('company_data', 3600, function () {
            return Company::first();
        });
        
        $logoUrl = null;
        if ($company && $company->logo && Storage::disk('public')->exists($company->logo)) {
            $logoUrl = Storage::url($company->logo);
        }
        
        // Compartir a TODAS las vistas (se ejecuta solo 1 vez en boot)
        View::share('companyLogo', $logoUrl);
    }
}
