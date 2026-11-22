<?php

namespace Database\Factories\Cms;

use App\Models\Cms\ContactInquiry;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ContactInquiry>
 */
class ContactInquiryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'inquiry_type' => 'demo',
            'name' => fake()->name(),
            'email' => fake()->safeEmail(),
            'school_name' => fake()->company(),
            'role' => 'administrator',
            'message' => fake()->sentence(),
        ];
    }
}
