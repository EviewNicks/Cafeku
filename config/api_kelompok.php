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
            'list' => '/api/recomendations.php?action=read',
            'detail' => '/api/recomendations.php?action=read&id={id}',
            'create' => '/api/recomendations.php?action=create',
            'update' => '/api/recomendations.php?action=update',
            'delete' => '/api/recomendations.php?action=delete&id={id}'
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
        'base_url' => 'https://projekkelompok4-production-3d9b.up.railway.app',
        'endpoints' => [
            'login' => '/api/login',
            'makanan_list' => '/api/makanan',
            'makanan_create' => '/api/makanan',
            'makanan_update' => '/api/makanan/{id}',
            'makanan_delete' => '/api/makanan/{id}',
            'minuman_list' => '/api/minuman',
            'minuman_create' => '/api/minuman',
            'minuman_update' => '/api/minuman/{id}',
            'minuman_delete' => '/api/minuman/{id}'
        ],
        'icon' => 'bi-cup-straw',
        'color' => '#F59E0B',
        'type' => 'food_beverage',
        'status' => 'active',
        'auth' => [
            'type' => 'login',
            'credentials' => [
                'email' => 'almutawakkilpaletari@gmail.com',
                'password' => 'cobacoba'
            ]
        ]
    ],

    5 => [
        'name' => 'Kelompok 5 - Coffee Shop',
        'description' => 'Coffee Shop API - Kopi dan NonKopi products management',
        'base_url' => 'https://projek5-production.up.railway.app',
        'endpoints' => [
            'kopi_list' => '/api/kopi',
            'kopi_create' => '/api/kopi',
            'nonkopi_list' => '/api/nonkopi',
            'nonkopi_create' => '/api/nonkopi',
            'update' => '/api/nonkopi/{id}', // API uses nonkopi untuk semua updates
            'delete' => '/api/nonkopi/{id}'  // API uses nonkopi untuk semua deletes
        ],
        'icon' => 'bi-cpu-fill',
        'color' => '#EF4444',
        'type' => 'coffee_shop',
        'status' => 'active'
    ],

    6 => [
        'name' => 'Kelompok 6 - House Cafe',
        'description' => 'House Cafe Reservasi API - Supabase table reservations system',
        'base_url' => 'https://rsjauhzcwslcsoktbplq.supabase.co',
        'endpoints' => [
            'list' => '/rest/v1/reservasi',
            'detail' => '/rest/v1/reservasi?id=eq.{id}',
            'create' => '/rest/v1/reservasi',
            'update' => '/rest/v1/reservasi?id=eq.{id}',
            'delete' => '/rest/v1/reservasi?id=eq.{id}'
        ],
        'icon' => 'bi-calendar-check',
        'color' => '#8B5CF6',
        'type' => 'reservasi',
        'status' => 'active',
        'auth' => [
            'type' => 'supabase',
            'apikey' => 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6InJzamF1aHpjd3NsY3Nva3RicGxxIiwicm9sZSI6ImFub24iLCJpYXQiOjE3NTkzMjI3NzUsImV4cCI6MjA3NDg5ODc3NX0.EPNgXjJxtKRyPiWVXGm79aWBEV4rQiNolsR7n5sa_p8',
            'authorization' => 'Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6InJzamF1aHpjd3NsY3Nva3RicGxxIiwicm9sZSI6ImFub24iLCJpYXQiOjE3NTkzMjI3NzUsImV4cCI6MjA3NDg5ODc3NX0.EPNgXjJxtKRyPiWVXGm79aWBEV4rQiNolsR7n5sa_p8'
        ]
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
