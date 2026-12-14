<?php

namespace Database\Factories;

use App\Models\Listing;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Listing>
 */
class ListingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $items = [
            'gpu' => ['RTX 3060', 'RTX 4070', 'RX 6700 XT'],
            'cpu' => ['Ryzen 5 5600', 'i5-12400F'],
            'ram'=> ['kingston', 'corsair'],
            'monitor'=> ['4k', '1080p'],
            'casing'=> ['full', 'mid', 'mini'],
        ];

        $category = fake()->randomElement(array_keys($items));

        return [
            'title' => fake()->randomElement($items[$category]),
            'description' => fake()->sentence(12),
            'price' => fake()->numberBetween(1000, 100000),
            'category' => $category,
            'condition'=> fake()->randomElement([
                'mint','used','broken'
            ]),
            'location'=> fake()->randomElement([
                'KL','Johor','Selangor'
            ]),
        ];
    }
}
