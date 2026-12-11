<?php

namespace App\Providers;

use Carbon\CarbonImmutable;
<<<<<<< HEAD
use Illuminate\Support\Facades\Blade;
=======
>>>>>>> d226ccbd0c6dea1d7962d1a3e05d426a382d4a66
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
<<<<<<< HEAD
        Blade::anonymousComponentPath(resource_path('views/layouts'), 'layouts');
=======
        $this->configureDefaults();
>>>>>>> d226ccbd0c6dea1d7962d1a3e05d426a382d4a66
    }

    /**
     * Configure default behaviors for production-ready applications.
     */
    protected function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);

        DB::prohibitDestructiveCommands(
            app()->isProduction(),
        );

        Password::defaults(fn (): ?Password => app()->isProduction()
            ? Password::min(12)
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols()
                ->uncompromised()
            : null,
        );
    }
}
