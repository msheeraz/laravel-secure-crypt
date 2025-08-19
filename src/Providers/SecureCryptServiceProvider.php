<?php

namespace LaravelSecureCrypt\Providers;

use Illuminate\Support\ServiceProvider;
use LaravelSecureCrypt\SecureCrypt;

class SecureCryptServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->mergeConfigFrom(__DIR__ . '/../../config/secure-crypt.php', 'secure-crypt');

        $this->app->singleton(SecureCrypt::class, function ($app) {
            return new SecureCrypt(
                config('secure-crypt.passphrase'),
                config('secure-crypt')
            );
        });
    }

    public function boot()
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/../../config/secure-crypt.php' => config_path('secure-crypt.php'),
            ], 'config');
        }
    }
}
