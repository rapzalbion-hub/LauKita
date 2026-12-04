<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\ProductVariant;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'title'            => 'NOVUSNINE Core Hoodie',
                'slug'             => 'novusnine-core-hoodie',
                'description'      => 'Premium heavyweight hoodie dengan detail bordir eksklusif. Dibuat dari 100% cotton fleece 420gsm untuk kenyamanan maksimal.',
                'price'            => 450000,
                'status'           => 'active',
                'is_featured'      => true,
                'preorder_deadline'=> now()->addDays(30),
                'variants' => [
                    ['size' => 'S',  'color' => 'Black', 'stock' => 10],
                    ['size' => 'M',  'color' => 'Black', 'stock' => 15],
                    ['size' => 'L',  'color' => 'Black', 'stock' => 12],
                    ['size' => 'XL', 'color' => 'Black', 'stock' => 8],
                    ['size' => 'S',  'color' => 'White', 'stock' => 5],
                    ['size' => 'M',  'color' => 'White', 'stock' => 10],
                    ['size' => 'L',  'color' => 'White', 'stock' => 7],
                ],
            ],
            [
                'title'            => 'NOVUSNINE Graphic Tee',
                'slug'             => 'novusnine-graphic-tee',
                'description'      => 'Kaos dengan print grafis eksklusif. Material cotton combed 30s yang lembut dan breathable.',
                'price'            => 250000,
                'status'           => 'active',
                'is_featured'      => true,
                'preorder_deadline'=> now()->addDays(21),
                'variants' => [
                    ['size' => 'S',  'color' => 'Black', 'stock' => 20],
                    ['size' => 'M',  'color' => 'Black', 'stock' => 25],
                    ['size' => 'L',  'color' => 'Black', 'stock' => 20],
                    ['size' => 'XL', 'color' => 'Black', 'stock' => 15],
                    ['size' => 'XXL','color' => 'Black', 'stock' => 10],
                ],
            ],
            [
                'title'            => 'NOVUSNINE Cargo Pants',
                'slug'             => 'novusnine-cargo-pants',
                'description'      => 'Cargo pants dengan desain minimalis dan material ripstop premium. Dilengkapi dengan multiple pocket untuk fungsionalitas tinggi.',
                'price'            => 550000,
                'status'           => 'active',
                'is_featured'      => true,
                'preorder_deadline'=> now()->addDays(45),
                'variants' => [
                    ['size' => '28', 'color' => 'Black', 'stock' => 8],
                    ['size' => '30', 'color' => 'Black', 'stock' => 10],
                    ['size' => '32', 'color' => 'Black', 'stock' => 10],
                    ['size' => '34', 'color' => 'Black', 'stock' => 6],
                    ['size' => '30', 'color' => 'Olive', 'stock' => 8],
                    ['size' => '32', 'color' => 'Olive', 'stock' => 8],
                ],
            ],
        ];

        foreach ($products as $data) {
            $variants = $data['variants'];
            unset($data['variants']);

            $product = Product::firstOrCreate(['slug' => $data['slug']], $data);

            foreach ($variants as $variant) {
                ProductVariant::firstOrCreate(
                    [
                        'product_id' => $product->id,
                        'size'       => $variant['size'],
                        'color'      => $variant['color'],
                    ],
                    ['stock' => $variant['stock']]
                );
            }
        }

        $this->command->info('Products seeded successfully.');
    }
}
