<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class QrCodeFactory extends Factory
{
    public function definition()
    {
        return [
            'identifier' => $this->faker->uuid,
            'target_url' => $this->faker->url,
            'metadata' => json_encode([
                'created_by' => $this->faker->email,
                'purpose' => $this->faker->sentence
            ])
        ];
    }
}
