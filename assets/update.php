<?php
require '../db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id = $_POST['id'];
    $serial_number = $_POST['serial_number'];
    $device_name = $_POST['device_name'];
    $price = $_POST['price'];
    $status = $_POST['status'];
    $category_id = $_POST['category_id'];

    $stmt = $pdo->prepare("
        UPDATE assets SET
            serial_number = :serial_number,
            device_name = :device_name,
            price = :price,
            status = :status,
            category_id = :category_id
        WHERE id = :id
    ");

    $stmt->execute([
        ':id' => $id,
        ':serial_number' => $serial_number,
        ':device_name' => $device_name,
        ':price' => $price,
        ':status' => $status,
        ':category_id' => $category_id
    ]);

    header("Location: read.php?msg=updated&name=" . urlencode($device_name));
    exit();
}
?>