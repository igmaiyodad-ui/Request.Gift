<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $occasions = [
        ['name' => 'Wisuda', 'image' => 'Bucket 1.png'],
        ['name' => 'Birthday', 'image' => 'Bucket 4.png'],
        ['name' => 'Gift & Hampers', 'image' => 'Bucket 2.png'],
        ['name' => 'Anniversary', 'image' => 'Bucket 5.png'],
        ['name' => 'Love & Romance', 'image' => 'Bucket 3.png'],
        ['name' => 'Just Because', 'image' => 'Bucket 4.png'],
    ];

    $bestSellers = [
        [
            'name' => 'Pink Blossom',
            'price' => 'Rp 185.000',
            'rating' => 5,
            'reviews' => 112,
            'image' => 'Bucket 1.png'
        ],
        [
            'name' => 'Maroon Garden',
            'price' => 'Rp 245.000',
            'rating' => 5,
            'reviews' => 89,
            'image' => 'Bucket 2.png'
        ],
        [
            'name' => 'Midnight Lily',
            'price' => 'Rp 275.000',
            'rating' => 5,
            'reviews' => 76,
            'image' => 'Bucket 3.png'
        ],
        [
            'name' => 'Blush Elegance',
            'price' => 'Rp 259.000',
            'rating' => 5,
            'reviews' => 98,
            'image' => 'Bucket 4.png'
        ],
        [
            'name' => 'Classic Dark Roses',
            'price' => 'Rp 299.000',
            'rating' => 5,
            'reviews' => 124,
            'image' => 'Bucket 5.png'
        ],
    ];

    return view('welcome', compact('occasions', 'bestSellers'));
});