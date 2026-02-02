<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Women', 'slug' => 'women', 'sort_order' => 1],
            ['name' => 'Men', 'slug' => 'men', 'sort_order' => 2],
            ['name' => 'Kids', 'slug' => 'kids', 'sort_order' => 3],
            ['name' => 'Accessories', 'slug' => 'accessories', 'sort_order' => 4],
        ];

        foreach ($categories as $cat) {
            Category::create(array_merge($cat, [
                'description' => 'Shop ' . $cat['name'] . ' collection',
                'is_active' => true,
            ]));
        }

        $men = Category::where('slug', 'men')->first();
        if ($men) {
            $subs = [
                ['name' => 'T-Shirts', 'slug' => 'men-tshirts', 'sort_order' => 1],
                ['name' => 'Hoodies & Sweats', 'slug' => 'men-hoodies', 'sort_order' => 2],
                ['name' => 'Outerwear', 'slug' => 'men-outerwear', 'sort_order' => 3],
                ['name' => 'Pants', 'slug' => 'men-pants', 'sort_order' => 4],
            ];
            foreach ($subs as $sub) {
                Category::create([
                    'name' => $sub['name'],
                    'slug' => $sub['slug'],
                    'parent_id' => $men->id,
                    'sort_order' => $sub['sort_order'],
                    'is_active' => true,
                ]);
            }
        }

        $women = Category::where('slug', 'women')->first();
        if ($women) {
            $subs = [
                ['name' => 'Tops', 'slug' => 'women-tops', 'sort_order' => 1],
                ['name' => 'Hoodies & Sweats', 'slug' => 'women-hoodies', 'sort_order' => 2],
                ['name' => 'Dresses', 'slug' => 'women-dresses', 'sort_order' => 3],
                ['name' => 'Pants', 'slug' => 'women-pants', 'sort_order' => 4],
            ];
            foreach ($subs as $sub) {
                Category::create([
                    'name' => $sub['name'],
                    'slug' => $sub['slug'],
                    'parent_id' => $women->id,
                    'sort_order' => $sub['sort_order'],
                    'is_active' => true,
                ]);
            }
        }
    }
}
