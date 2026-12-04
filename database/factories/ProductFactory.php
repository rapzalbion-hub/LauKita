<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * ProductFactory
 * Digunakan untuk membuat data produk dummy saat testing
 * Contoh: Product::factory()->count(5)->create()
 */
class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        $title = 'NOVUSNINE ' . fake()->randomElement([
            'Hoodie', 'Tee', 'Cargo Pants', 'Jacket', 'Sweatpants', 'Cap', 'Bomber'
        ]) . ' ' . strtoupper(fake()->lexify('??'));

        return [
            'title'             => $title,
            'slug'              => Str::slug($title) . '-' . fake()->unique()->numberBetween(1, 9999),
            'description'       => fake()->paragraphs(2, true),
            'price'             => fake()->randomElement([150000, 250000, 350000, 450000, 550000]),
            'thumbnail'         => null,
            'status'            => fake()->randomElement(['active', 'active', 'active', 'coming_soon']),
            'preorder_deadline' => fake()->boolean(70)
                ? now()->addDays(fake()->numberBetween(7, 60))
                : null,
            'is_featured'       => fake()->boolean(30),
        ];
    }

    /**
     * Produk aktif
     */
    public function active(): static
    {
        return $this->state(['status' => 'active']);
    }

    /**
     * Produk dengan preorder aktif
     */
    public function withPreorder(int $days = 30): static
    {
        return $this->state([
            'status'            => 'active',
            'preorder_deadline' => now()->addDays($days),
        ]);
    }

    /**
     * Produk featured
     */
    public function featured(): static
    {
        return $this->state(['is_featured' => true]);
    }
}
