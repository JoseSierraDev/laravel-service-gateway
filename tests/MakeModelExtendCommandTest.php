<?php

namespace LaravelServiceGateway\Tests;

use Illuminate\Support\Facades\File;

class MakeModelExtendCommandTest extends TestCase
{
    /** @test */
    public function it_generates_a_model_and_all_related_classes_when_options_are_passed()
    {
        $modelName = 'TestModel';
        
        // El comando make:model extendido debería llamar a make:service y make:gateway si se pasan las opciones
        $this->artisan('make:model', [
            'name' => $modelName,
            '--service' => true,
            '--gateway' => true,
            '--validator' => true,
        ])->assertExitCode(0);

        $this->assertTrue(File::exists(app_path('Models/' . $modelName . '.php')), 'Model not found');
        $this->assertTrue(File::exists(app_path('Services/Models/' . $modelName . 'Service.php')), 'Service not found');
        $this->assertTrue(File::exists(app_path('Gateways/Models/' . $modelName . 'Gateway.php')), 'Gateway not found');
        $this->assertTrue(File::exists(app_path('Validators/Models/' . $modelName . 'Validator.php')), 'Validator not found');
    }
}
