<?php

namespace SimpleSoftwareIO\QrCode;

use Illuminate\Support\ServiceProvider;

class QrCodeServiceProvider extends ServiceProvider
{
    /**
     * Register the service provider.
     * A new Generator is created on every resolution, so options never leak between QrCodes.
     */
    public function register(): void
    {
        $this->app->bind(Generator::class, fn () => new Generator());
        $this->app->alias(Generator::class, 'qrcode');
    }

    /**
     * Get the services provided by the provider.
     *
     * @return array<int, string>
     */
    public function provides(): array
    {
        return [Generator::class, 'qrcode'];
    }
}
