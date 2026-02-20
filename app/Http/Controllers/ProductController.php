<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = [
            ['id' => 1, 'name' => 'Smartphone Pro Max', 'brand' => 'TechCorp', 'price' => 1099.99],
            ['id' => 2, 'name' => 'Noise Cancelling Headphones', 'brand' => 'AudioMax', 'price' => 299.50],
            ['id' => 3, 'name' => 'Gaming Laptop', 'brand' => 'GamerZ', 'price' => 1500.00],
            ['id' => 4, 'name' => 'Smartwatch Series 5', 'brand' => 'WristTech', 'price' => 199.99],
            ['id' => 5, 'name' => '4K Mirrorless Camera', 'brand' => 'LensCrafter', 'price' => 850.00],
        ];

        return view('products', compact('products'));
    }
}
