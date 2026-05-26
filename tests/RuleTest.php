<?php

namespace LaravelServiceGateway\Tests;

use LaravelServiceGateway\Validators\Rule;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rules\Exists;
use Illuminate\Validation\Rules\Unique;

class RuleTest extends TestCase
{
    /** @test */
    public function it_can_create_a_rule_instance()
    {
        $rule = Rule::rules();
        $this->assertInstanceOf(Rule::class, $rule);
    }

    /** @test */
    public function it_can_add_basic_rules()
    {
        $rules = Rule::rules()
            ->required()
            ->string()
            ->get();

        $this->assertContains('required', $rules);
        $this->assertContains('string', $rules);
    }

    /** @test */
    public function it_can_handle_boolean_and_int_rules()
    {
        $rules = Rule::rules()
            ->boolean()
            ->int()
            ->get();

        $this->assertContains('boolean', $rules);
        $this->assertContains('integer', $rules);
    }

    /** @test */
    public function it_can_handle_nullable_and_array_rules()
    {
        $rules = Rule::rules()
            ->nullable()
            ->array()
            ->get();

        $this->assertContains('nullable', $rules);
        $this->assertContains('array', $rules);
    }

    /** @test */
    public function it_can_handle_unsigned_numeric_rules()
    {
        $rules = Rule::rules()->unsignedNumeric(true)->get();
        $this->assertContains('numeric', $rules);
        $this->assertContains('gte:0', $rules);

        $rules = Rule::rules()->unsignedNumeric(false)->get();
        $this->assertContains('numeric', $rules);
        $this->assertContains('gt:0', $rules);
    }

    /** @test */
    public function it_can_handle_email_rules()
    {
        $rules = Rule::rules()->email(true, 100, 5)->get();
        
        $this->assertContains('required', $rules);
        $this->assertContains('string', $rules);
        $this->assertContains('max:100', $rules);
        $this->assertContains('min:5', $rules);
        $this->assertContains('email', $rules);
    }

    /** @test */
    public function it_can_handle_date_and_between_rules()
    {
        $rules = Rule::rules()
            ->date()
            ->between(1, 10)
            ->get();

        $this->assertContains('date_format:Y-m-d', $rules);
        $this->assertContains('between:1,10', $rules);
    }

    /** @test */
    public function it_can_handle_min_rule()
    {
        $rules = Rule::rules()->min(10)->get();
        $this->assertContains('min:10', $rules);
    }

    /** @test */
    public function it_can_handle_exist_rule()
    {
        $model = new class extends Model {
            protected $table = 'test_table';
        };
        $modelClass = get_class($model);

        $rules = Rule::rules()->exist($modelClass)->get();

        $found = false;
        foreach ($rules as $rule) {
            if ($rule instanceof Exists) {
                $found = true;
                $this->assertEquals('exists:test_table,id', (string) $rule);
            }
        }
        $this->assertTrue($found, 'Exists rule not found');
    }

    /** @test */
    public function it_can_handle_unique_rule()
    {
        $model = new class extends Model {
            protected $table = 'test_table';
        };
        $modelClass = get_class($model);

        $rules = Rule::rules()->unique($modelClass)->get();

        $found = false;
        foreach ($rules as $rule) {
            if ($rule instanceof Unique) {
                $found = true;
                $this->assertStringContainsString('unique:test_table,id', (string) $rule);
            }
        }
        $this->assertTrue($found, 'Unique rule not found');
    }

    /** @test */
    public function it_can_handle_model_rule()
    {
        $model = new class extends Model {
            protected $table = 'test_table';
        };
        $modelClass = get_class($model);

        $rules = Rule::rules()->model($modelClass)->get();

        $this->assertContains('required', $rules);
        $this->assertContains('integer', $rules);
        $this->assertContains('gt:0', $rules);
        
        $foundExist = false;
        foreach ($rules as $rule) {
            if ($rule instanceof Exists) {
                $foundExist = true;
            }
        }
        $this->assertTrue($foundExist, 'Exists rule not found in model()');
    }

    /** @test */
    public function it_throws_exception_for_invalid_model_in_exist()
    {
        $this->expectException(\InvalidArgumentException::class);
        Rule::rules()->exist('NonExistentClass');
    }
}
