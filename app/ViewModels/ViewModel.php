<?php

namespace App\ViewModels;

use Illuminate\Contracts\Support\Arrayable;
use ReflectionClass;
use ReflectionMethod;

abstract class ViewModel implements Arrayable
{
    /** @return array<string, mixed> */
    public function toArray(): array
    {
        $methods = (new ReflectionClass($this))->getMethods(
            ReflectionMethod::IS_PUBLIC,
        );

        return collect($methods)
            ->map(fn (ReflectionMethod $method) => $method->name)
            ->diff(['__construct', 'toArray'])
            ->mapWithKeys(fn (string $name) => [
                $name => $this->{$name}(),
            ])
            ->all();
    }
}
