<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Glaze;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Glaze>
 */
class GlazeFactory extends Factory
{
    public function definition(): array
    {
        $name = Str::title($this->faker->unique()->words(2, true));

        return [
            'name' => $name,
            'slug' => Str::slug($name),
            'color' => $this->faker->hexColor(),
            'description' => $this->faker->sentence(),
            'is_active' => true,
        ];
    }

    public function retired(): static
    {
        return $this->state(['is_active' => false]);
    }
}
