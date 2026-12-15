<?php

use Illuminate\Container\Container;
use PHPUnit\Framework\TestCase;
use SimpleSoftwareIO\QrCode\Generator;
use SimpleSoftwareIO\QrCode\QrCodeServiceProvider;

class QrCodeServiceProviderTest extends TestCase
{
    private Container $app;

    protected function setUp(): void
    {
        $this->app = new Container;
        (new QrCodeServiceProvider($this->app))->register();
    }

    public function test_it_resolves_the_generator_by_class_name()
    {
        $this->assertInstanceOf(Generator::class, $this->app->make(Generator::class));
    }

    public function test_it_keeps_the_qrcode_alias()
    {
        $this->assertInstanceOf(Generator::class, $this->app->make('qrcode'));
    }

    public function test_every_resolution_returns_a_fresh_generator()
    {
        $this->assertNotSame($this->app->make(Generator::class), $this->app->make(Generator::class));
    }
}
