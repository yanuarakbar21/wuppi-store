<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    private function img($name, $bg = '0a1628')
    {
        $encoded = rawurlencode($name);
        return "/img/placeholder?text={$encoded}&bg={$bg}";
    }

    private function bg($color)
    {
        $map = [
            'Navy' => '0a1628', 'Charcoal' => '2d2d2d', 'Black' => '0a0a0a',
            'Khaki' => 'b4a88a', 'Camel' => 'c4a070', 'Tan' => 'c4a882',
            'White' => 'e8e0d4', 'Light Blue' => '8ab4d4', 'Pink' => 'd4a0b0',
            'Navy Dark' => '0f1f3d', 'Grey' => '6a6a6a', 'Olive' => '5a6a3a',
            'Stone' => '8a8a7a', 'Burgundy' => '4a1a2a', 'Forest' => '1a3a2a',
        ];
        return $map[$color] ?? '0a1628';
    }

    public function run(): void
    {
        $suits = Category::create([
            'name' => 'Suits',
            'slug' => 'suits',
            'description' => 'Sharp, tailored suits for every business occasion.',
        ]);

        $shirts = Category::create([
            'name' => 'Shirts',
            'slug' => 'shirts',
            'description' => 'Premium dress shirts in a variety of fits and fabrics.',
        ]);

        $ties = Category::create([
            'name' => 'Ties & Accessories',
            'slug' => 'ties-accessories',
            'description' => 'Complete your look with premium accessories.',
        ]);

        $trousers = Category::create([
            'name' => 'Trousers',
            'slug' => 'trousers',
            'description' => 'Well-tailored trousers for the modern professional.',
        ]);

        $outerwear = Category::create([
            'name' => 'Outerwear',
            'slug' => 'outerwear',
            'description' => 'Elegant coats and jackets for every season.',
        ]);

        Product::create([
            'category_id' => $suits->id,
            'name' => 'Executive Wool Suit',
            'slug' => 'executive-wool-suit',
            'description' => 'A masterfully tailored two-piece suit crafted from premium Italian wool. Features a notch lapel, two-button closure, and straight-leg trousers. Perfect for boardroom meetings and formal business events.',
            'price' => 895.00,
            'sale_price' => 749.00,
            'image' => $this->img('Executive Wool Suit', '0a1628'),
            'sizes' => ['38S', '38R', '40R', '40L', '42R', '42L', '44R', '44L'],
            'colors' => ['Navy', 'Charcoal', 'Black'],
            'featured' => true,
        ]);

        Product::create([
            'category_id' => $suits->id,
            'name' => 'Modern Fit Blazer',
            'slug' => 'modern-fit-blazer',
            'description' => 'A versatile single-breasted blazer in a modern slim fit. Made from a lightweight wool-blend fabric with natural stretch. Features patch pockets and a soft shoulder for a relaxed yet polished look.',
            'price' => 595.00,
            'image' => $this->img('Modern Fit Blazer', '1a2a4a'),
            'sizes' => ['38R', '40R', '42R', '44R', '46R'],
            'colors' => ['Navy', 'Light Grey', 'Tan'],
            'featured' => true,
        ]);

        Product::create([
            'category_id' => $shirts->id,
            'name' => 'Luxury Cotton Oxford Shirt',
            'slug' => 'luxury-cotton-oxford-shirt',
            'description' => 'The ultimate wardrobe essential. Made from 100% long-staple cotton with a soft wash for comfort. Features a button-down collar, chest pocket, and adjustable cuffs.',
            'price' => 145.00,
            'image' => $this->img('Oxford Shirt', 'e8e0d4'),
            'sizes' => ['S', 'M', 'L', 'XL', 'XXL'],
            'colors' => ['White', 'Light Blue', 'Pink', 'Striped Blue'],
            'featured' => true,
        ]);

        Product::create([
            'category_id' => $shirts->id,
            'name' => 'Premium French Cuff Shirt',
            'slug' => 'premium-french-cuff-shirt',
            'description' => 'An elegant dress shirt featuring French cuffs perfect for silk cufflinks. Tailored from high-thread-count Egyptian cotton with a spread collar. Ideal for formal occasions and black-tie events.',
            'price' => 195.00,
            'image' => $this->img('French Cuff Shirt', 'f0e8dc'),
            'sizes' => ['S', 'M', 'L', 'XL', 'XXL'],
            'colors' => ['White', 'Ivory', 'Pale Blue'],
            'featured' => true,
        ]);

        Product::create([
            'category_id' => $shirts->id,
            'name' => 'Slim Fit Performance Shirt',
            'slug' => 'slim-fit-performance-shirt',
            'description' => 'Engineered for the modern professional on the go. Stretch fabric with moisture-wicking technology keeps you comfortable from morning meetings to evening events. Wrinkle-resistant for easy travel.',
            'price' => 125.00,
            'sale_price' => 99.00,
            'image' => $this->img('Performance Shirt', '4a7a9a'),
            'sizes' => ['S', 'M', 'L', 'XL', 'XXL'],
            'colors' => ['White', 'Blue', 'Grey', 'Navy'],
            'featured' => false,
        ]);

        Product::create([
            'category_id' => $ties->id,
            'name' => 'Italian Silk Tie',
            'slug' => 'italian-silk-tie',
            'description' => 'Handcrafted in Como, Italy from the finest silk. Classic 8cm width with a four-fold construction. The perfect finishing touch for any business ensemble.',
            'price' => 95.00,
            'image' => $this->img('Italian Silk Tie', '4a1a2a'),
            'sizes' => null,
            'colors' => ['Navy', 'Burgundy', 'Forest Green', 'Silver', 'Black'],
            'featured' => true,
        ]);

        Product::create([
            'category_id' => $ties->id,
            'name' => 'Leather Belt - Classic',
            'slug' => 'leather-belt-classic',
            'description' => 'Full-grain Italian leather belt with a brushed nickel buckle. 35mm width suitable for all suit and trouser styles. A timeless accessory built to last.',
            'price' => 85.00,
            'image' => $this->img('Classic Belt', '3a2a1a'),
            'sizes' => ['30', '32', '34', '36', '38', '40'],
            'colors' => ['Black', 'Dark Brown', 'Tan'],
            'featured' => false,
        ]);

        Product::create([
            'category_id' => $ties->id,
            'name' => 'Cufflink Set - Silver',
            'slug' => 'cufflink-set-silver',
            'description' => 'Elegant sterling silver cufflinks with a subtle brushed finish. Presented in a premium leather case. The perfect gift for the discerning gentleman.',
            'price' => 145.00,
            'image' => $this->img('Cufflink Set', 'b0b0b0'),
            'sizes' => null,
            'colors' => ['Silver', 'Gold', 'Black Onyx'],
            'featured' => false,
        ]);

        Product::create([
            'category_id' => $trousers->id,
            'name' => 'Wool Blend Dress Trousers',
            'slug' => 'wool-blend-dress-trousers',
            'description' => 'Smart, well-tailored trousers crafted from a premium wool blend. Features a flat front, side pockets, and a tapered leg. Perfect for the office or dressed-down Fridays.',
            'price' => 295.00,
            'sale_price' => 249.00,
            'image' => $this->img('Dress Trousers', '2d2d2d'),
            'sizes' => ['30/30', '30/32', '32/30', '32/34', '34/30', '34/34', '36/32', '36/34'],
            'colors' => ['Navy', 'Charcoal', 'Khaki', 'Black'],
            'featured' => true,
        ]);

        Product::create([
            'category_id' => $trousers->id,
            'name' => 'Chino Pants - Classic Fit',
            'slug' => 'chino-pants-classic-fit',
            'description' => 'A wardrobe staple reimagined. Mid-weight cotton twill chinos with a classic straight leg fit. Pre-washed for softness and comfort from the first wear.',
            'price' => 165.00,
            'image' => $this->img('Chino Pants', 'b4a88a'),
            'sizes' => ['30/30', '30/32', '32/30', '32/34', '34/32', '34/34', '36/32', '36/34'],
            'colors' => ['Khaki', 'Navy', 'Olive', 'Stone'],
            'featured' => false,
        ]);

        Product::create([
            'category_id' => $outerwear->id,
            'name' => 'Classic Wool Overcoat',
            'slug' => 'classic-wool-overcoat',
            'description' => 'A timeless wool overcoat crafted from dense Italian wool. Features a peak lapel, two-button closure, and storm flaps. Fully lined with interior pockets. A true investment piece.',
            'price' => 1295.00,
            'image' => $this->img('Wool Overcoat', '2d2d2d'),
            'sizes' => ['38R', '40R', '42R', '44R', '46R'],
            'colors' => ['Charcoal', 'Camel', 'Black', 'Navy'],
            'featured' => true,
        ]);

        Product::create([
            'category_id' => $outerwear->id,
            'name' => 'Lightweight Trench Coat',
            'slug' => 'lightweight-trench-coat',
            'description' => 'A refined take on the classic trench coat. Water-resistant cotton gabardine with a removable liner for year-round wear. Features epaulets, waist tie, and button-off storm flap.',
            'price' => 695.00,
            'image' => $this->img('Trench Coat', 'c4a070'),
            'sizes' => ['S', 'M', 'L', 'XL', 'XXL'],
            'colors' => ['Khaki', 'Navy', 'Black'],
            'featured' => false,
        ]);
    }
}
