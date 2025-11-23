<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProductController extends Controller
{
    /**
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $products = [
            [
                'id' => 1,
                'name' => 'Laptop ASUS ROG Strix G15',
                'price' => 15000000,
                'stock' => 25,
                'created_at' => '2024-01-15 10:30:00'
            ],
            [
                'id' => 2,
                'name' => 'Mouse Logitech G502 HERO',
                'price' => 750000,
                'stock' => 50,
                'created_at' => '2024-01-16 14:20:00'
            ],
            [
                'id' => 3,
                'name' => 'Keyboard Mechanical RGB',
                'price' => 1200000,
                'stock' => 8,
                'created_at' => '2024-01-18 09:15:00'
            ],
            [
                'id' => 4,
                'name' => 'Monitor LG UltraGear 27 inch',
                'price' => 3500000,
                'stock' => 15,
                'created_at' => '2024-01-20 11:45:00'
            ],
            [
                'id' => 5,
                'name' => 'Headset Gaming HyperX Cloud',
                'price' => 850000,
                'stock' => 0,
                'created_at' => '2024-01-22 16:00:00'
            ],
            [
                'id' => 6,
                'name' => 'Webcam Logitech HD 1080p',
                'price' => 450000,
                'stock' => 30,
                'created_at' => '2024-01-25 08:30:00'
            ],
            [
                'id' => 7,
                'name' => 'SSD Samsung 970 EVO 1TB',
                'price' => 1800000,
                'stock' => 12,
                'created_at' => '2024-02-01 13:20:00'
            ],
            [
                'id' => 8,
                'name' => 'RAM Corsair Vengeance DDR4 16GB',
                'price' => 900000,
                'stock' => 40,
                'created_at' => '2024-02-05 10:00:00'
            ],
            [
                'id' => 9,
                'name' => 'Cooling Pad Laptop RGB',
                'price' => 250000,
                'stock' => 5,
                'created_at' => '2024-02-10 15:30:00'
            ],
            [
                'id' => 10,
                'name' => 'USB Hub 7 Port USB 3.0',
                'price' => 180000,
                'stock' => 20,
                'created_at' => '2024-02-12 09:45:00'
            ],
            [
                'id' => 11,
                'name' => 'Mousepad Gaming Extended XXL',
                'price' => 150000,
                'stock' => 35,
                'created_at' => '2024-02-15 14:00:00'
            ],
            [
                'id' => 12,
                'name' => 'Microphone Blue Yeti USB',
                'price' => 2500000,
                'stock' => 7,
                'created_at' => '2024-02-18 11:30:00'
            ],
        ];

        return view('product.index', compact('products'));
    }
}