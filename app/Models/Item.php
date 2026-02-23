<?php

namespace App\Models;

class Item
{
    private static $baseItems = [
        ['id' => 1, 'name' => 'Laptop', 'price' => 20000],
        ['id' => 2, 'name' => 'Phone', 'price' => 15000],
        ['id' => 3, 'name' => 'Tablet', 'price' => 12000],
    ];

    public static function all()
    {
        return session()->get('items', self::$baseItems);
    }

    public static function find($id)
    {
        foreach (self::all() as $item) {
            if ($item['id'] == $id) return $item;
        }
        return null;
    }

    public static function add($name, $price)
    {
        $items = self::all();

        $newItem = [
            'id' => count($items) + 1,
            'name' => $name,
            'price' => $price
        ];

        $items[] = $newItem;

        session(['items' => $items]);
    }
}