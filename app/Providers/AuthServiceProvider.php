<?php

namespace App\Providers;

use App\Models\User;
use App\Policies\UserPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Notifications\Messages\MailMessage;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array
     */
    protected $policies = [
        // 'App\Models\Model' => 'App\Policies\ModelPolicy',
        \App\Models\User::class => \App\Policies\UserPolicy::class,
        \App\Models\Pet::class => \App\Policies\PetPolicy::class,
        \App\Models\Treatment::class => \App\Policies\TreatmentPolicy::class,
        \App\Models\Product::class => \App\Policies\ProductPolicy::class,
        \App\Models\Adoption::class => \App\Policies\AdoptionPolicy::class,
        \App\Models\Appointment::class => \App\Policies\AppointmentPolicy::class,
        \App\Models\Proveedor::class => \App\Policies\ProveedorPolicy::class,
        \App\Models\Sale::class => \App\Policies\SalePolicy::class,
        \App\Models\Order::class => \App\Policies\OrderPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     *
     * @return void
     */
    public function boot()
    {
        $this->registerPolicies();

        // Personalización del correo de verificación (mantén esto)
        VerifyEmail::toMailUsing(function ($notifiable, $url) {
            return (new MailMessage)
                ->subject('Verificar correo')
                ->line('Haga clic en el siguiente botón para verificar su correo electrónico.')
                ->action('Verificar correo', $url);
        });

        //  Gate compatible con el boolean 'admin' y el rol Spatie 'admin'
        Gate::define('admin-users', function (User $user) {
            return ($user->admin === 1) || $user->hasRole('admin');
        });
    }
}
