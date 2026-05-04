<?php

namespace LaravelServiceGateway\Tests;

use Illuminate\Support\Facades\File;

class MakeServiceCommandTest extends TestCase
{
    /** @test */
    public function it_generates_a_service_class()
    {
        $serviceName = 'TestService';
        $this->artisan('make:service', ['name' => $serviceName])
            ->assertExitCode(0);

        $path = app_path('Services/' . $serviceName . '.php');
        $this->assertTrue(File::exists($path));
        
        $content = File::get($path);
        $this->assertStringContainsString('namespace App\Services;', $content);
        $this->assertStringContainsString('class ' . $serviceName, $content);
    }
}
