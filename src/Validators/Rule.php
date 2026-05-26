<?php

namespace LaravelServiceGateway\Validators;

use Illuminate\Database\Eloquent\Model;


/**
 *
 * @method self required(bool $required = true)
 * @method self exist(string $modelClass, string|null $column = null, \Closure|null $callback = null)
 * @method self model(string $modelClass, bool $required = true, string|null $column = null, \Closure|null $callback = null)
 * @method self id()
 * @method self email(bool $required = true, int|null $max = null, int|null $min = null)
 * @method self boolean()
 * @method self int()
 * @method self nullable()
 * @method self unsignedNumeric(bool $includeZero = false)
 * @method self unsignedInt(bool $includeZero = false)
 * @method self string(bool $required = true, int|null $max = null, int|null $min = null)
 * @method self date()
 * @method self between(mixed ...$options)
 * @method self unique(string $modelClass, string|null $column = null, \Closure|null $callback = null, mixed $ignore = null, string|null $ignoreColumn = null)
 * @method self array()
 * @method self min(int $min)
 */

class Rule
{

    use Rules;

    private array $rules =[];

    public static function rules(): Rule
    {
        return new self();
    }

    public function get() : array
    {
        return $this->rules;
    }

    public function add($rule): self
    {
        if(is_array($rule)){
            $this->merge($rule);
        }else{
            $this->rules[] = $rule;
        }
        return $this;
    }

    private function merge($rules): void
    {
        foreach ($rules as $rule) {
            if ($rule !== null) {
                $this->add($rule);
            }
        }
    }

    public function __call($method, $arguments)
    {

        $method = '_'.$method;
        if (method_exists($this, $method)) {
            $result = call_user_func([$this, $method], ...$arguments);
            return  $this->add($result);
        }
        return $this;
    }

}