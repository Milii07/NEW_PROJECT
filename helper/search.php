<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$pages = [
    '/new_project/views/general/home/list.php'          => ['home', 'dashboard', 'ballina'],
    '/new_project/views/general/brands/list.php'        => ['brands', 'brand', 'marka', 'audi', 'bmw', 'mercedes'],
    '/new_project/views/general/cars/list.php'          => ['cars', 'car', 'makina', 'automjete', 'audi', 'bmw', 'mercedes'],
    '/new_project/views/general/client_management/list.php' => ['clients', 'klient', 'user', 'useri'],
    '/new_project/views/general/reservations/list.php'  => ['reservations', 'rezervime', 'booking'],
    '/new_project/views/general/categories/list.php'    => ['categories', 'category', 'kategorite'],
    '/new_project/views/general/order_status/list.php'    => ['order status', 'gjendja', 'makinat', 'Gjendja e Makines']
];

if (isset($_GET['q']) && !empty(trim($_GET['q']))) {
    $search = strtolower(trim($_GET['q']));
    $searchWords = preg_split('/\s+/', $search);

    $found = false;
    foreach ($pages as $url => $keywords) {

        if (!is_array($keywords)) continue;

        foreach ($searchWords as $word) {
            if (in_array($word, array_map('strtolower',  $keywords))) {
                header("Location: $url");
                exit;
            }
        }
    }

    $notFound = true;
}
