<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Tag;

class TagSeeder extends Seeder
{
    public function run()
    {
        $tags = ['Новинка', 'Розпродаж', 'Популярне', 'Обмежена серія'];
        foreach ($tags as $name) {
            Tag::create(['name' => $name]);
        }
    }
}
