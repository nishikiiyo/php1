<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\MenuItem;
use Illuminate\Database\Seeder;

/**
 * OPTIONAL sample data. Only fills in what is missing, so it will not
 * duplicate your existing categories. Run: php artisan db:seed --class=MenuItemSeeder
 */
class MenuItemSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            'Food' => [['Chicken Adobo with Rice', 65], ['Pork Sisig', 75], ['Beef Tapa', 80], ['Pancit Canton', 45]],
            'Drinks' => [['Iced Coffee', 50], ['Milk Tea', 60], ['Calamansi Juice', 35], ['Bottled Water', 20]],
            'Desserts' => [['Halo-Halo', 70], ['Leche Flan', 45], ['Turon (2 pcs)', 30], ['Mais con Yelo', 40]],
        ];

        foreach ($data as $categoryName => $items) {
            $category = Category::firstOrCreate(['name' => $categoryName]);
            foreach ($items as [$name, $price]) {
                MenuItem::firstOrCreate(
                    ['name' => $name, 'category_id' => $category->id],
                    ['price' => $price, 'is_available' => true]
                );
            }
        }
    }
}
