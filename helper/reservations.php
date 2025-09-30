<?php

include $_SERVER['DOCUMENT_ROOT'].'/new_project/db/db.php';

// Merr klientët dhe makinat (të gjitha, me brand dhe kategori)
$clients = $mysqli->query("SELECT id, full_name FROM clients ORDER BY full_name ASC")->fetch_all(MYSQLI_ASSOC);
$cars = $mysqli->query("
    SELECT c.id, c.model, c.vin, c.price_per_day,
           COALESCE(b.name, '-') AS brand_name,
           COALESCE(cat.name, '-') AS category_name
    FROM cars c
    LEFT JOIN brands b ON c.brand_id = b.id
    LEFT JOIN categories cat ON c.category_id = cat.id
")->fetch_all(MYSQLI_ASSOC);

// CREATE Rezervim
if(isset($_POST['create'])){
    $client_id = $_POST['client_id'];
    $car_id = $_POST['car_id'];
    $start_date = $_POST['start_date'];
    $time = $_POST['time']; // <-- kolona e re
    $end_date = $_POST['end_date'];

    // Kontrollo nëse makina është e lirë në këtë periudhë
    $check = $mysqli->prepare("
        SELECT COUNT(*) AS cnt FROM reservations
        WHERE car_id=? AND status!='cancelled'
        AND NOT (end_date < ? OR start_date > ?)
    ");
    $check->bind_param("iss", $car_id, $start_date, $end_date);
    $check->execute();
    $res_check = $check->get_result()->fetch_assoc();
    $check->close();

    if($res_check['cnt'] > 0){
        $_SESSION['message'] = "Makina është e rezervuar në këtë periudhë!";
        header("Location: /new_project/views/general/reservations/list.php");
        exit;
    }

    // Merr info makine
    $car = $mysqli->query("SELECT brand_id, category_id, price_per_day FROM cars WHERE id=$car_id")->fetch_assoc();
    $brand_id = $car['brand_id'] ?? 0;
    $category_id = $car['category_id'] ?? 0;
    $price_per_day = $car['price_per_day'];

    // Llogarit total price
    $days = (strtotime($end_date) - strtotime($start_date)) / 86400 + 1;
    $total_price = $price_per_day * $days;

    // Insert në DB me kolonën time
    $stmt = $mysqli->prepare("
        INSERT INTO reservations 
        (client_id, car_id, brand_id, category_id, start_date, time, end_date, total_price, status) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'pending')
    ");
    $stmt->bind_param("iiiisssd", $client_id, $car_id, $brand_id, $category_id, $start_date, $time, $end_date, $total_price);
    $stmt->execute();
    $stmt->close();

    $_SESSION['message'] = "Rezervimi u krijua me sukses!";
    header("Location: /new_project/views/general/reservations/list.php");
    exit;
}

// DELETE rezervim
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    $stmt = $mysqli->prepare("DELETE FROM reservations WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    $_SESSION['message'] = "Rezervimi u fshi me sukses!";
    header("Location: /new_project/views/general/reservations/list.php");
    exit;
}

// Merr të gjitha rezervimet për tabelën, përfshi kolonën time
$reservations_result = $mysqli->query("
    SELECT r.*, r.time, c.model, c.vin, 
           COALESCE(b.name, '-') AS brand_name, 
           COALESCE(cat.name, '-') AS category_name, 
           cl.full_name AS client_name
    FROM reservations r
    JOIN cars c ON r.car_id = c.id
    LEFT JOIN brands b ON c.brand_id = b.id
    LEFT JOIN categories cat ON c.category_id = cat.id
    JOIN clients cl ON r.client_id = cl.id
    ORDER BY r.id DESC
");
$reservations = $reservations_result->fetch_all(MYSQLI_ASSOC);
