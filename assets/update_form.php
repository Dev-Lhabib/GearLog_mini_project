<?php
include '../db.php';

if (!isset($_GET['id'])) {
    die("ID is required");
}

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM assets WHERE id = :id");
$stmt->execute([':id' => $id]);
$asset = $stmt->fetch(PDO::FETCH_ASSOC);

$catStmt = $pdo->query("SELECT id, name FROM categories");
$categories = $catStmt->fetchAll(PDO::FETCH_ASSOC);
$statusOptions = ['Deployed', 'In Storage', 'Under Repair'];

if (!$asset) {
    die("Asset not found");
}
?>

<style>
    body {font-family: Arial, sans-serif; margin: 40px;}
    h2 {color: #333;}
    form {background: #f9f9f9; padding: 20px; border: 1px solid #ddd; width: 400px; border-radius: 5px;}
    form input[type="text"],
    form select {width: 100%; padding: 8px; margin: 8px 0 15px 0; box-sizing: border-box; border: 1px solid #ccc; border-radius: 3px;}
    form button {background-color: #2196F3; color: white; padding: 10px 20px; border: none; border-radius: 3px; cursor: pointer;}
    form button:hover {background-color: #1976D2;}
    a.back-link {display: inline-block; margin-top: 15px; text-decoration: none; color: #333;}
    a.back-link:hover {text-decoration: underline;}
    label {font-weight: bold;}
</style>

<h2>Update Asset</h2>
<form action="update.php" method="POST">
    <input type="hidden" name="id" value="<?= $asset['id'] ?>">

    Serial Number: <input type="text" name="serial_number" value="<?= $asset['serial_number'] ?>" required>
    Device Name: <input type="text" name="device_name" value="<?= $asset['device_name'] ?>" required>
    Price: <input type="text" name="price" value="<?= $asset['price'] ?>" required>
    
    Status:
    <select name="status" required>
        <?php foreach ($statusOptions as $status): ?>
            <option value="<?= $status ?>" <?= $asset['status']==$status ? 'selected' : '' ?>><?= $status ?></option>
        <?php endforeach; ?>
    </select>

    Category:
    <select name="category_id" required>
        <?php foreach ($categories as $cat): ?>
            <option value="<?= $cat['id'] ?>" <?= $asset['category_id']==$cat['id'] ? 'selected' : '' ?>><?= $cat['name'] ?></option>
        <?php endforeach; ?>
    </select>

    <button type="submit">Update</button>
</form>

<a href="read.php" class="back-link">Back to Assets List</a>
