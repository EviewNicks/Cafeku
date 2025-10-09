<?php

return [
    1 => [
        'name' => 'Kelompok 1 - Fashion Products',
        'description' => 'Maguru Public API - Product endpoints untuk rental fashion',
        'base_url' => 'https://rental-baju.netlify.app',
        'endpoints' => [
            'list' => '/api/public/products',
            'detail' => '/api/public/products/{id}',
            'create' => '/api/public/products',
            'update' => '/api/public/products/{id}',
            'delete' => '/api/public/products/{id}',
            'categories' => '/api/categories'
        ],
        'icon' => 'bi-bag-fill',
        'color' => '#EC4899',
        'type' => 'products',
        'status' => 'active'
    ],

    2 => [
        'name' => 'Kelompok 2 - Tripnesia',
        'description' => 'Tripnesia API - Travel booking system (flight, hotel, tour)',
        'base_url' => 'https://tripnesia-vm51.vercel.app',
        'endpoints' => [
            'list' => '/api/bookings?action=list',
            'detail' => '/api/bookings?action=detail&id={id}',
            'create' => '/api/bookings?action=create',
            'update' => '/api/bookings?action=update&id={id}',
            'delete' => '/api/bookings?action=delete&id={id}'
        ],
        'icon' => 'bi-airplane-fill',
        'color' => '#3B82F6',
        'type' => 'bookings',
        'status' => 'active'
    ],

    3 => [
        'name' => 'Kelompok 3 - GadgetHouse',
        'description' => 'GadgetHouse API - Rekomendasi produk gadget dan elektronik',
        'base_url' => 'http://www.cvjayatehnik.com',
        'endpoints' => [
            'list' => '/api/recomendations.php'
        ],
        'icon' => 'bi-laptop',
        'color' => '#10B981',
        'type' => 'gadgets',
        'status' => 'active',
        'auth' => [
            'type' => 'bearer',
            'token' => 'Tokengadgethouse'
        ]
    ],

    4 => [
        'name' => 'Kelompok 4 - Krusit F&B',
        'description' => 'Food & Beverage API - Makanan dan Minuman endpoints',
        'base_url' => 'https://projekkelompok4-production.up.railway.app',
        'endpoints' => [
            'makanan' => '/api/makanan',
            'minuman' => '/api/minuman'
        ],
        'icon' => 'bi-cup-straw',
        'color' => '#F59E0B',
        'type' => 'food_beverage',
        'status' => 'active'
    ],

    5 => [
        'name' => 'Kelompok 5',
        'description' => 'Coming Soon',
        'base_url' => '#',
        'endpoints' => [],
        'icon' => 'bi-cpu-fill',
        'color' => '#EF4444',
        'type' => 'generic',
        'status' => 'pending'
    ],

    6 => [
        'name' => 'Kelompok 6',
        'description' => 'Coming Soon',
        'base_url' => '#',
        'endpoints' => [],
        'icon' => 'bi-clipboard-data',
        'color' => '#8B5CF6',
        'type' => 'generic',
        'status' => 'pending'
    ],

    7 => [
        'name' => 'Kelompok 7',
        'description' => 'Coming Soon',
        'base_url' => '#',
        'endpoints' => [],
        'icon' => 'bi-diagram-3',
        'color' => '#06B6D4',
        'type' => 'generic',
        'status' => 'pending'
    ],

    8 => [
        'name' => 'Kelompok 8',
        'description' => 'Coming Soon',
        'base_url' => '#',
        'endpoints' => [],
        'icon' => 'bi-layers-fill',
        'color' => '#84CC16',
        'type' => 'generic',
        'status' => 'pending'
    ],

    9 => [
        'name' => 'Kelompok 9',
        'description' => 'Coming Soon',
        'base_url' => '#',
        'endpoints' => [],
        'icon' => 'bi-cloud-fill',
        'color' => '#F97316',
        'type' => 'generic',
        'status' => 'pending'
    ],

    10 => [
        'name' => 'Kelompok 10',
        'description' => 'Coming Soon',
        'base_url' => '#',
        'endpoints' => [],
        'icon' => 'bi-star-fill',
        'color' => '#EC4899',
        'type' => 'generic',
        'status' => 'pending'
    ]
];
