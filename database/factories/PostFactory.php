<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class PostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'user_id'        => random_int(1,2),
            'category_id'    => random_int(1, 10),
            'title'          => $this->faker->realText(32),
            'content'        => $this->faker->realText(32),
            'thumbnail_path' => $this->faker->imageUrl(),
        ];
    }
}
