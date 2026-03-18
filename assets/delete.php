<?php
require  '../db.php';

if (isset($_POST['id'])) {

    $id = $_POST['id'];

    $stmt = $pdo->prepare("DELETE FROM assets WHERE id = :id");
    $stmt->execute([
        ':id' => $id
    ]);

    header("Location: read.php?msg=deleted");
    exit();
}
?>