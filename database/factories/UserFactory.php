<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class UserFactory extends Factory
{
    public function definition(): array
    {
        return [
            'phone'     => fake()->phoneNumber,
            'device_id' => Str::random(40),
            'status'    => 'active',
        ];
    }
}
