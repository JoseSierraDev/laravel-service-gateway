<?php

namespace LaravelServiceGateway\Tests;

use Illuminate\Support\Facades\File;

class MakeValidatorCommandTest extends TestCase
{
    /** @test */
    public function it_generates_a_validator_class()
    {
        $validatorName = 'TestValidator';
        $this->artisan('make:validator', ['name' => $validatorName])
            ->assertExitCode(0);

        $path = app_path('Validators/' . $validatorName . '.php');
        $this->assertTrue(File::exists($path));
        
        $content = File::get($path);
        $this->assertStringContainsString('namespace App\Validators;', $content);
        $this->assertStringContainsString('class ' . $validatorName, $content);
        $this->assertStringContainsString('extends BaseValidator', $content);
    }
}
