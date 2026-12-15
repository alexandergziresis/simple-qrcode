<?php

use PHPUnit\Framework\TestCase;
use SimpleSoftwareIO\QrCode\DataTypes\WiFi;

class WiFiTest extends TestCase
{
    private WiFi $wifi;

    public function setUp(): void
    {
        $this->wifi = new WiFi();
    }

    public function test_it_generates_a_proper_format_with_just_the_ssid()
    {
        $this->wifi->create([
            0 => [
                'ssid' => 'foo',
            ],
        ]);

        $properFormat = 'WIFI:S:foo;';

        $this->assertEquals($properFormat, strval($this->wifi));
    }

    public function test_it_generates_a_proper_format_for_a_ssid_that_is_hidden()
    {
        $this->wifi->create([
            0 => [
                'ssid'   => 'foo',
                'hidden' => 'true',
            ],
        ]);

        $properFormat = 'WIFI:S:foo;H:true;';

        $this->assertEquals($properFormat, strval($this->wifi));
    }

    public function test_it_generates_a_proper_format_for_a_ssid_encryption_and_password()
    {
        $this->wifi->create([
            0 => [
                'ssid'       => 'foo',
                'encryption' => 'WPA',
                'password'   => 'bar',
            ],
        ]);

        $properFormat = 'WIFI:T:WPA;S:foo;P:bar;';

        $this->assertEquals($properFormat, strval($this->wifi));
    }

    public function test_it_generates_a_proper_format_for_a_ssid_encryption_password_and_is_hidden()
    {
        $this->wifi->create([
            0 => [
                'ssid'       => 'foo',
                'encryption' => 'WPA',
                'password'   => 'bar',
                'hidden'     => 'true',
            ],
        ]);

        $properFormat = 'WIFI:T:WPA;S:foo;P:bar;H:true;';

        $this->assertEquals($properFormat, strval($this->wifi));
    }

    public function test_it_escapes_special_characters_in_ssid_and_password()
    {
        $this->wifi->create([
            0 => [
                'ssid'       => 'my;net',
                'encryption' => 'WPA',
                'password'   => 'a;b,c:d\\e"f',
            ],
        ]);

        $properFormat = 'WIFI:T:WPA;S:my\\;net;P:a\\;b\\,c\\:d\\\\e\\"f;';

        $this->assertEquals($properFormat, strval($this->wifi));
    }

    public function test_it_formats_boolean_hidden_values()
    {
        $this->wifi->create([
            0 => [
                'ssid'   => 'foo',
                'hidden' => true,
            ],
        ]);

        $this->assertEquals('WIFI:S:foo;H:true;', strval($this->wifi));
    }
}
