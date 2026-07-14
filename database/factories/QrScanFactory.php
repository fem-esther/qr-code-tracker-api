<?php

namespace Database\Factories;

use App\Models\QrCode;
use Illuminate\Database\Eloquent\Factories\Factory;

class QrScanFactory extends Factory
{
    public function definition()
    {
        return [
            'qr_code_id' => QrCode::factory(),
            'ip_address' => $this->faker->ipv4,
            'user_agent' => $this->faker->userAgent,
            'referrer' => $this->faker->optional()->url,
            'country' => $this->faker->countryCode,
            'device_type' => $this->faker->randomElement(['mobile', 'tablet', 'desktop', 'bot'])
        ];
    }
}
