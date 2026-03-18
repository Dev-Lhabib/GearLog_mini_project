<?php
require '../db.php';

$statusStmt = $pdo->query("SELECT DISTINCT status FROM assets");
$statusOptions = $statusStmt->fetchAll(PDO::FETCH_COLUMN);

$catStmt = $pdo->query("SELECT id, name FROM categories");
$categories = $catStmt->fetchAll(PDO::FETCH_ASSOC);

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $serial_number = $_POST['serial_number'];
    $device_name = $_POST['device_name'];
    $price = $_POST['price'];
    $status = $_POST['status'];
    $category_id = $_POST['category_id'];

    $check = $pdo->prepare("SELECT COUNT(*) FROM assets WHERE serial_number = :sn");
    $check->execute([':sn' => $serial_number]);

    if ($check->fetchColumn() > 0) {
        $message = "❌ Serial number already exists!";
        $messageType = 'error';
    } else {
        $stmt = $pdo->prepare("
            INSERT INTO assets (serial_number, device_name, price, status, category_id)
            VALUES (:serial_number, :device_name, :price, :status, :category_id)
        ");

        $stmt->execute([
            ':serial_number' => $serial_number,
            ':device_name' => $device_name,
            ':price' => $price,
            ':status' => $status,
            ':category_id' => $category_id
        ]);

        $message = "✅ New asset added successfully!";
        $messageType = 'success';
    }
}
?>

<style>
body { font-family: Arial, sans-serif; margin: 40px; }
h2 { color: #333; }
form { background: #f9f9f9; padding: 20px; border: 1px solid #ddd; width: 400px; border-radius: 5px; }
form input[type="text"], form select { width: 100%; padding: 8px; margin: 8px 0 15px 0; box-sizing: border-box; border: 1px solid #ccc; border-radius: 3px; }
form button { background-color: #4CAF50; color: white; padding: 10px 20px; border: none; border-radius: 3px; cursor: pointer; }
form button:hover { background-color: #45a049; }
a { display: inline-block; margin-top: 15px; text-decoration: none; color: #333; }
a:hover { text-decoration: underline; }
label { font-weight: bold; }

.message {
    padding: 12px 15px;
    border-radius: 5px;
    margin-bottom: 15px;
    font-weight: bold;
}

.message.success { background-color: #4CAF50; color: white; }
.message.error { background-color: #f44336; color: white; }
</style>

<h2>Add New Asset</h2>

<?php if ($message): ?>
    <div class="message <?= $messageType ?>"><?= $message ?></div>
<?php endif; ?>

<form action="" method="POST">
    Serial Number: <input type="text" name="serial_number" placeholder="Enter serial number" required>
    Device Name: <input type="text" name="device_name" placeholder="Enter device name" required>
    Price: <input type="text" name="price" placeholder="Enter price" required>
    
    Status:
    <select name="status" required>
        <?php foreach ($statusOptions as $status): ?>
            <option value="<?= $status ?>"><?= $status ?></option>
        <?php endforeach; ?>
    </select>

    Category:
    <select name="category_id" required>
        <?php foreach ($categories as $cat): ?>
            <option value="<?= $cat['id'] ?>"><?= $cat['name'] ?></option>
        <?php endforeach; ?>
    </select>
    
    <button type="submit">Add Asset</button>
</form>

<a href="read.php">Back to Assets List</a>