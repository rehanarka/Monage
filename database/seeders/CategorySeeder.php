<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Gaji', 'type' => 'income'],
            ['name' => 'Bonus', 'type' => 'income'],
            ['name' => 'Makan', 'type' => 'expense'],
            ['name' => 'Transportasi', 'type' => 'expense'],
            ['name' => 'Hiburan', 'type' => 'expense'],
            ['name' => 'Tagihan', 'type' => 'expense'],
            ['name'=> 'Shopping', 'type'=> 'expense'],
            ['name'=> 'Lain-lain', 'type'=> 'expense'],
        ];

        foreach ($categories as $cat) {
            Category::create($cat);
        }
    }
}