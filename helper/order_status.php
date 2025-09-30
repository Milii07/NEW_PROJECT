<?php

include $_SERVER['DOCUMENT_ROOT'] . '/new_project/db/db.php';

// Merr të gjitha makinat me brand dhe kategori
$cars_result = $mysqli->query("
    SELECT c.id, c.model, c.vin, c.price_per_day, c.images,
           COALESCE(b.name,'-') AS brand_name,
           COALESCE(cat.name,'-') AS category_name
    FROM cars c
    LEFT JOIN brands b ON c.brand_id = b.id
    LEFT JOIN categories cat ON c.category_id = cat.id
    ORDER BY c.model ASC
");
$cars = $cars_result->fetch_all(MYSQLI_ASSOC);

// Merr rezervimet aktive për çdo makinë
$reservations_result = $mysqli->query("
    SELECT car_id, start_date, end_date
    FROM reservations
    WHERE status != 'cancelled'
");
$reservations_all = $reservations_result->fetch_all(MYSQLI_ASSOC);

// Organizojmë rezervimet sipas makinës
$reservations_by_car = [];
foreach ($reservations_all as $r) {
    $reservations_by_car[$r['car_id']][] = $r;
}

// Funksion për të kontrolluar gjendjen e makinës
function getCarStatus($car_id, $reservations_by_car)
{
    if (isset($reservations_by_car[$car_id])) {
        foreach ($reservations_by_car[$car_id] as $res) {
            if (date('Y-m-d') >= $res['start_date'] && date('Y-m-d') <= $res['end_date']) {
                return [
                    'status' => 'E zënë',
                    'start' => $res['start_date'],
                    'end' => $res['end_date']
                ];
            }
        }
    }
    return ['status' => 'E lirë', 'start' => null, 'end' => null];
}

// Funksion për të marrë fotot e makinës
function getCarImages($images)
{
    if (empty($images)) return [];
    return explode(',', $images);
}
