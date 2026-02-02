<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class GroceryProductsSeeder extends Seeder
{
    public function run(): void
    {
        // Create Categories
        $fruits = Category::firstOrCreate(
            ['slug' => 'fruits'],
            [
                'name' => 'Fruits',
                'description' => 'Fresh fruits and vegetables',
                'is_active' => true,
                'sort_order' => 1,
            ]
        );

        $vegetables = Category::firstOrCreate(
            ['slug' => 'vegetables'],
            [
                'name' => 'Vegetables',
                'description' => 'Fresh vegetables',
                'is_active' => true,
                'sort_order' => 2,
            ]
        );

        $dairy = Category::firstOrCreate(
            ['slug' => 'dairy'],
            [
                'name' => 'Dairy & Eggs',
                'description' => 'Milk, cheese, eggs and dairy products',
                'is_active' => true,
                'sort_order' => 3,
            ]
        );

        $meat = Category::firstOrCreate(
            ['slug' => 'meat-seafood'],
            [
                'name' => 'Meat & Seafood',
                'description' => 'Fresh meat and seafood',
                'is_active' => true,
                'sort_order' => 4,
            ]
        );

        $beverages = Category::firstOrCreate(
            ['slug' => 'beverages'],
            [
                'name' => 'Beverages',
                'description' => 'Drinks and beverages',
                'is_active' => true,
                'sort_order' => 5,
            ]
        );

        $snacks = Category::firstOrCreate(
            ['slug' => 'snacks'],
            [
                'name' => 'Snacks',
                'description' => 'Snacks and chips',
                'is_active' => true,
                'sort_order' => 6,
            ]
        );

        // Products Data
        $products = [
            // Fruits
            [
                'name' => 'Fresh Apples',
                'category_id' => $fruits->id,
                'sku' => 'FRU-APP-001',
                'short_description' => 'Crisp and sweet red apples',
                'description' => 'Fresh, crisp red apples perfect for snacking or cooking. Rich in fiber and vitamin C.',
                'base_price' => 4.99,
                'discount_price' => 3.99,
                'discount_start' => now(),
                'discount_end' => now()->addDays(7),
                'is_active' => true,
                'is_featured' => true,
                'variants' => [
                    ['name' => '1kg', 'price' => 4.99, 'stock_quantity' => 50, 'sku' => 'FRU-APP-001-1KG'],
                    ['name' => '2kg', 'price' => 8.99, 'stock_quantity' => 30, 'sku' => 'FRU-APP-001-2KG'],
                    ['name' => '5kg', 'price' => 19.99, 'stock_quantity' => 20, 'sku' => 'FRU-APP-001-5KG'],
                ],
            ],
            [
                'name' => 'Bananas',
                'category_id' => $fruits->id,
                'sku' => 'FRU-BAN-001',
                'short_description' => 'Sweet and ripe bananas',
                'description' => 'Fresh yellow bananas, perfect for breakfast or smoothies. High in potassium.',
                'base_price' => 2.99,
                'is_active' => true,
                'variants' => [
                    ['name' => '1kg', 'price' => 2.99, 'stock_quantity' => 100, 'sku' => 'FRU-BAN-001-1KG'],
                    ['name' => '2kg', 'price' => 5.49, 'stock_quantity' => 60, 'sku' => 'FRU-BAN-001-2KG'],
                ],
            ],
            [
                'name' => 'Oranges',
                'category_id' => $fruits->id,
                'sku' => 'FRU-ORA-001',
                'short_description' => 'Juicy fresh oranges',
                'description' => 'Sweet and juicy oranges packed with vitamin C.',
                'base_price' => 3.99,
                'is_active' => true,
                'variants' => [
                    ['name' => '1kg', 'price' => 3.99, 'stock_quantity' => 40, 'sku' => 'FRU-ORA-001-1KG'],
                    ['name' => '3kg', 'price' => 10.99, 'stock_quantity' => 25, 'sku' => 'FRU-ORA-001-3KG'],
                ],
            ],

            // Vegetables
            [
                'name' => 'Fresh Tomatoes',
                'category_id' => $vegetables->id,
                'sku' => 'VEG-TOM-001',
                'short_description' => 'Ripe red tomatoes',
                'description' => 'Fresh, juicy red tomatoes perfect for salads and cooking.',
                'base_price' => 3.49,
                'is_active' => true,
                'is_featured' => true,
                'variants' => [
                    ['name' => '500g', 'price' => 3.49, 'stock_quantity' => 80, 'sku' => 'VEG-TOM-001-500G'],
                    ['name' => '1kg', 'price' => 6.49, 'stock_quantity' => 50, 'sku' => 'VEG-TOM-001-1KG'],
                ],
            ],
            [
                'name' => 'Carrots',
                'category_id' => $vegetables->id,
                'sku' => 'VEG-CAR-001',
                'short_description' => 'Fresh organic carrots',
                'description' => 'Crisp and sweet organic carrots, great for snacking or cooking.',
                'base_price' => 2.99,
                'is_active' => true,
                'variants' => [
                    ['name' => '500g', 'price' => 2.99, 'stock_quantity' => 60, 'sku' => 'VEG-CAR-001-500G'],
                    ['name' => '1kg', 'price' => 5.49, 'stock_quantity' => 40, 'sku' => 'VEG-CAR-001-1KG'],
                ],
            ],
            [
                'name' => 'Broccoli',
                'category_id' => $vegetables->id,
                'sku' => 'VEG-BRO-001',
                'short_description' => 'Fresh green broccoli',
                'description' => 'Nutritious fresh broccoli, rich in vitamins and fiber.',
                'base_price' => 4.99,
                'is_active' => true,
                'variants' => [
                    ['name' => '1 piece', 'price' => 4.99, 'stock_quantity' => 30, 'sku' => 'VEG-BRO-001-PC'],
                    ['name' => '500g', 'price' => 4.99, 'stock_quantity' => 25, 'sku' => 'VEG-BRO-001-500G'],
                ],
            ],

            // Dairy
            [
                'name' => 'Fresh Milk',
                'category_id' => $dairy->id,
                'sku' => 'DAI-MIL-001',
                'short_description' => 'Whole milk 1 liter',
                'description' => 'Fresh whole milk, pasteurized and homogenized.',
                'base_price' => 3.99,
                'is_active' => true,
                'is_featured' => true,
                'variants' => [
                    ['name' => '1L', 'price' => 3.99, 'stock_quantity' => 100, 'sku' => 'DAI-MIL-001-1L'],
                    ['name' => '2L', 'price' => 7.49, 'stock_quantity' => 80, 'sku' => 'DAI-MIL-001-2L'],
                ],
            ],
            [
                'name' => 'Free Range Eggs',
                'category_id' => $dairy->id,
                'sku' => 'DAI-EGG-001',
                'short_description' => '12 free range eggs',
                'description' => 'Fresh free range eggs from happy hens.',
                'base_price' => 5.99,
                'is_active' => true,
                'variants' => [
                    ['name' => '6 eggs', 'price' => 3.49, 'stock_quantity' => 50, 'sku' => 'DAI-EGG-001-6'],
                    ['name' => '12 eggs', 'price' => 5.99, 'stock_quantity' => 70, 'sku' => 'DAI-EGG-001-12'],
                    ['name' => '24 eggs', 'price' => 10.99, 'stock_quantity' => 40, 'sku' => 'DAI-EGG-001-24'],
                ],
            ],
            [
                'name' => 'Cheddar Cheese',
                'category_id' => $dairy->id,
                'sku' => 'DAI-CHE-001',
                'short_description' => 'Aged cheddar cheese',
                'description' => 'Sharp and flavorful aged cheddar cheese.',
                'base_price' => 6.99,
                'is_active' => true,
                'variants' => [
                    ['name' => '200g', 'price' => 6.99, 'stock_quantity' => 45, 'sku' => 'DAI-CHE-001-200G'],
                    ['name' => '500g', 'price' => 15.99, 'stock_quantity' => 30, 'sku' => 'DAI-CHE-001-500G'],
                ],
            ],

            // Meat & Seafood
            [
                'name' => 'Chicken Breast',
                'category_id' => $meat->id,
                'sku' => 'MEA-CHI-001',
                'short_description' => 'Fresh chicken breast fillets',
                'description' => 'Fresh, boneless chicken breast fillets. Perfect for grilling or baking.',
                'base_price' => 12.99,
                'is_active' => true,
                'is_featured' => true,
                'variants' => [
                    ['name' => '500g', 'price' => 12.99, 'stock_quantity' => 35, 'sku' => 'MEA-CHI-001-500G'],
                    ['name' => '1kg', 'price' => 24.99, 'stock_quantity' => 25, 'sku' => 'MEA-CHI-001-1KG'],
                ],
            ],
            [
                'name' => 'Salmon Fillet',
                'category_id' => $meat->id,
                'sku' => 'MEA-SAL-001',
                'short_description' => 'Fresh Atlantic salmon',
                'description' => 'Fresh Atlantic salmon fillet, rich in omega-3 fatty acids.',
                'base_price' => 18.99,
                'is_active' => true,
                'variants' => [
                    ['name' => '300g', 'price' => 18.99, 'stock_quantity' => 20, 'sku' => 'MEA-SAL-001-300G'],
                    ['name' => '500g', 'price' => 29.99, 'stock_quantity' => 15, 'sku' => 'MEA-SAL-001-500G'],
                ],
            ],

            // Beverages
            [
                'name' => 'Orange Juice',
                'category_id' => $beverages->id,
                'sku' => 'BEV-OJU-001',
                'short_description' => '100% pure orange juice',
                'description' => 'Fresh squeezed 100% pure orange juice, no added sugar.',
                'base_price' => 4.99,
                'is_active' => true,
                'variants' => [
                    ['name' => '1L', 'price' => 4.99, 'stock_quantity' => 60, 'sku' => 'BEV-OJU-001-1L'],
                    ['name' => '2L', 'price' => 8.99, 'stock_quantity' => 40, 'sku' => 'BEV-OJU-001-2L'],
                ],
            ],
            [
                'name' => 'Bottled Water',
                'category_id' => $beverages->id,
                'sku' => 'BEV-WAT-001',
                'short_description' => 'Natural spring water',
                'description' => 'Pure natural spring water, 24 pack.',
                'base_price' => 8.99,
                'is_active' => true,
                'variants' => [
                    ['name' => '12 pack', 'price' => 4.99, 'stock_quantity' => 100, 'sku' => 'BEV-WAT-001-12'],
                    ['name' => '24 pack', 'price' => 8.99, 'stock_quantity' => 80, 'sku' => 'BEV-WAT-001-24'],
                ],
            ],

            // Snacks
            [
                'name' => 'Potato Chips',
                'category_id' => $snacks->id,
                'sku' => 'SNK-CHI-001',
                'short_description' => 'Classic salted potato chips',
                'description' => 'Crispy and delicious classic salted potato chips.',
                'base_price' => 3.99,
                'discount_price' => 2.99,
                'discount_start' => now(),
                'discount_end' => now()->addDays(14),
                'is_active' => true,
                'variants' => [
                    ['name' => '150g', 'price' => 3.99, 'stock_quantity' => 90, 'sku' => 'SNK-CHI-001-150G'],
                    ['name' => '300g', 'price' => 6.99, 'stock_quantity' => 50, 'sku' => 'SNK-CHI-001-300G'],
                ],
            ],
            [
                'name' => 'Mixed Nuts',
                'category_id' => $snacks->id,
                'sku' => 'SNK-NUT-001',
                'short_description' => 'Roasted mixed nuts',
                'description' => 'Premium roasted mixed nuts including almonds, cashews, and peanuts.',
                'base_price' => 12.99,
                'is_active' => true,
                'variants' => [
                    ['name' => '250g', 'price' => 12.99, 'stock_quantity' => 40, 'sku' => 'SNK-NUT-001-250G'],
                    ['name' => '500g', 'price' => 23.99, 'stock_quantity' => 30, 'sku' => 'SNK-NUT-001-500G'],
                ],
            ],
        ];

        foreach ($products as $productData) {
            $variants = $productData['variants'] ?? [];
            unset($productData['variants']);

            // Create product
            $product = Product::create([
                'name' => $productData['name'],
                'category_id' => $productData['category_id'],
                'sku' => $productData['sku'],
                'slug' => Str::slug($productData['name']),
                'short_description' => $productData['short_description'] ?? null,
                'description' => $productData['description'] ?? null,
                'base_price' => $productData['base_price'],
                'discount_price' => $productData['discount_price'] ?? null,
                'discount_start' => $productData['discount_start'] ?? null,
                'discount_end' => $productData['discount_end'] ?? null,
                'is_active' => $productData['is_active'] ?? true,
                'is_featured' => $productData['is_featured'] ?? false,
                'sort_order' => 0,
            ]);

            // Create variants
            foreach ($variants as $variantData) {
                ProductVariant::create([
                    'product_id' => $product->id,
                    'name' => $variantData['name'],
                    'sku' => $variantData['sku'] ?? null,
                    'price' => $variantData['price'],
                    'stock_quantity' => $variantData['stock_quantity'],
                    'min_stock_level' => 10,
                    'is_active' => true,
                ]);
            }

            $this->command->info("Created product: {$product->name} with " . count($variants) . " variants");
        }

        $this->command->info('Grocery products seeded successfully!');
    }
}
