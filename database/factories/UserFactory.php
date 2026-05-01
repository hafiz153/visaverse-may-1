<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use Silber\Bouncer\Database\Role;

class UserFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'name' => 'Rakibul Hasan',
            'email' => 'rakibulhasan@notionhive.com',
            'email_verified_at' => now(),
            'password' => bcrypt('admin@visa'),
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    public function unverified()
    {
        return $this->state(function (array $attributes) {
            return [
                'email_verified_at' => null,
            ];
        });
    }

    /**
     * Configure the model factory.
     *
     * @return $this
     */
    public function configure()
    {
        return $this->afterCreating(function ($user) {
            // Check if the role exists before syncing
            $roleExists = Role::where('id', 1)->exists();

            if ($roleExists) {
                $user->roles()->sync([1]);
            } else {
                // Create the role if it doesn't exist
                $role = Role::create(['name' => 'super_admin', 'title' => 'Super Admin']);
                $user->roles()->sync([$role->id]);
            }
        });
    }
}
