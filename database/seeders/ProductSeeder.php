<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;

class ProductSeeder extends Seeder
{
    public function run()
    {
        $electronics = Category::where('name', 'Електроніка')->first();
        $clothing = Category::where('name', 'Одяг')->first();

        $p1 = Product::create([
            'name' => 'Ноутбук для програміста',
            'price' => 25000,
            'category_id' => $electronics->id,
            'description' => 'Потужний ноутбук з SSD 1ТБ, ідеальний для кодування та ігор після роботи.'
        ]);

        $p2 = Product::create([
            'name' => 'Клавіатура з LED для кодингу у темряві',
            'price' => 3500,
            'category_id' => $electronics->id,
            'description' => 'Має підсвітку, яка робить нічні сесії програмування більш епічними.'
        ]);

        $p3 = Product::create([
            'name' => 'Мишка-антистрес',
            'price' => 1500,
            'category_id' => $electronics->id,
            'description' => 'Спеціальна мишка, яка допомагає відновити спокій після багатогодинного дебагу.'
        ]);

        $p4 = Product::create([
            'name' => 'Футболка для програміста',
            'price' => 700,
            'category_id' => $clothing->id,
            'description' => 'Зручна футболка з принтом "Hello World". Підійде для роботи та відпочинку.'
        ]);

        $p5 = Product::create([
            'name' => 'Шкарпетки "while(true){code();}"',
            'price' => 300,
            'category_id' => $clothing->id,
            'description' => 'Шкарпетки для програміста з нескінченним комфортом.'
        ]);

        $p6 = Product::create([
            'name' => 'Тапочки для програміста (не виходити з дому)',
            'price' => 500,
            'category_id' => $clothing->id,
            'description' => 'М’які тапочки для тих, хто весь день сидить за кодом.'
        ]);

        $p7 = Product::create([
            'name' => 'Худі "sudo make me coffee"',
            'price' => 1200,
            'category_id' => $clothing->id,
            'description' => 'Затишне худі для вечірнього кодування з написом, який говорить сам за себе.'
        ]);

        $p8 = Product::create([
            'name' => 'Масажер для шиї програміста (знімає стрес після коміту)',
            'price' => 800,
            'category_id' => $electronics->id,
            'description' => 'Масажер для шиї, щоб спина і шия не страждали від кодування.'
        ]);

        $p9 = Product::create([
            'name' => 'Штани "while(true){sleep();}"',
            'price' => 400,
            'category_id' => $clothing->id,
            'description' => 'Комфортні штани для тих, хто кодить нескінченно і любить сон у зручній позі.'
        ]);

        $p10 = Product::create([
            'name' => 'Таймер для програміста (щоб вставати та робити зарядку)',
            'price' => 600,
            'category_id' => $electronics->id,
            'description' => 'Нагадує робити перерви, вставати та розминати спину після довгих сесій кодування.'
        ]);


        $p1->tags()->attach([1, 3]);
        $p2->tags()->attach([2, 3]);
        $p3->tags()->attach([1, 4]);
        $p4->tags()->attach([2, 4]);
        $p5->tags()->attach([1]);
        $p6->tags()->attach([4]);
        $p7->tags()->attach([3]);
        $p8->tags()->attach([1, 4]);
        $p9->tags()->attach([2]);
        $p10->tags()->attach([1, 4]);
    }
}
