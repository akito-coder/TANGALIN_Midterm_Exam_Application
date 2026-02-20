<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = [
            ['name' => 'Classic Cheeseburger', 'category' => 'Main', 'price' => 120.00],
            ['name' => 'Loaded Fries', 'category' => 'Sides', 'price' => 85.00],
            ['name' => 'Clubhouse Sandwich', 'category' => 'Main', 'price' => 150.00],
            ['name' => 'Matcha Milkshake', 'category' => 'Beverage', 'price' => 110.00],
            ['name' => 'Iced Lemon Tea', 'category' => 'Beverage', 'price' => 60.00]
        ];

        return view('products', compact('products'));
    }
}