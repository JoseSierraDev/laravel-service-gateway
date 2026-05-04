<?php

namespace LaravelServiceGateway\Tests;

use Illuminate\Support\Facades\File;

class MakeGatewayCommandTest extends TestCase
{
    /** @test */
    public function it_generates_a_gateway_class()
    {
        $gatewayName = 'TestGateway';
        $this->artisan('make:gateway', ['name' => $gatewayName])
            ->assertExitCode(0);

        $path = app_path('Gateways/' . $gatewayName . '.php');
        $this->assertTrue(File::exists($path));
        
        $content = File::get($path);
        $this->assertStringContainsString('namespace App\Gateways;', $content);
        $this->assertStringContainsString('class ' . $gatewayName, $content);
    }
}
