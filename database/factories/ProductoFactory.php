<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Producto>
 */
class ProductoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->word(), // Nombre del producto
            'precio' => $this->faker->randomFloat(2, 1, 100), // Precio entre 1.00 y 100.00
            'email_company' => $this->faker->companyEmail(), // Email de empresa
            'is_active' => $this->faker->boolean(), // true o false
            'image_url' => $this->faker->imageUrl(), // URL de imagen
        ];
    }
}
