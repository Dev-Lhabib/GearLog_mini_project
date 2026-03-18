<?php
require '../db.php';

$totalStmt = $pdo->query("SELECT COUNT(*) AS total_assets, SUM(price) AS total_value FROM assets");
$total = $totalStmt->fetch(PDO::FETCH_ASSOC);

$statusStmt = $pdo->query("
    SELECT status, COUNT(*) AS count_status
    FROM assets
    GROUP BY status
");
$statusCounts = $statusStmt->fetchAll(PDO::FETCH_ASSOC);

$statusTotals = [];
foreach ($statusCounts as $row) {
    $statusTotals[$row['status']] = $row['count_status'];
}

$alert = '';
if (isset($_GET['msg'])) {
    switch($_GET['msg']) {
        case 'deleted':
            $alert = "✅ Asset deleted successfully!";
            break;
        case 'updated':
            $name = $_GET['name'] ?? '';
            $alert = "✅ Asset <strong>" . htmlspecialchars($name) . "</strong> updated successfully!";
            break;
        case 'added':
            $name = $_GET['name'] ?? '';
            $alert = "✅ Asset <strong>" . htmlspecialchars($name) . "</strong> added successfully!";
            break;
    }
}

$message = '';
if (isset($_GET['msg']) && $_GET['msg'] === 'deleted') {
    $message = '✅ Asset deleted successfully!';
}

$totalStmt = $pdo->query("SELECT SUM(price) as total_value FROM assets");
$totalValue = $total['total_value'] ?? 0;

// Calcule total of asset 
$totalStmt = $pdo->query("
    SELECT 
        (SELECT COUNT(*) FROM assets) AS total_assets,
        (SELECT SUM(price) FROM assets) AS total_value
");
$total = $totalStmt->fetch(PDO::FETCH_ASSOC);

$search = $_GET['search'] ?? '';

if ($search) {
    $stmt = $pdo->prepare("
        SELECT a.*, c.name AS category_name
        FROM assets a
        LEFT JOIN categories c ON a.category_id = c.id
        WHERE a.device_name LIKE :search1
        OR a.serial_number LIKE :search2
    ");

    $stmt->execute([
        ':search1' => "%$search%",
        ':search2' => "%$search%"
    ]);
} else {
    $stmt = $pdo->query("
        SELECT a.*, c.name AS category_name
        FROM assets a
        LEFT JOIN categories c ON a.category_id = c.id
    ");
}

$assets = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<style>
    body { font-family: Arial, sans-serif; margin: 40px; }
    h2 { color: #333; }
    a.add-button { display: inline-block; padding: 8px 12px; background-color: #4CAF50; color: white; text-decoration: none; border-radius: 3px; margin-bottom: 15px; }
    a.add-button:hover { background-color: #45a049; }
    table { width: 100%; border-collapse: collapse; margin-top: 10px; }
    th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
    th { background-color: #f2f2f2; color: #333; }
    tr:nth-child(even) { background-color: #f9f9f9; }
    tr:hover { background-color: #f1f1f1; }
    a.edit-button { color: #2196F3; text-decoration: none; margin-right: 5px; }
    a.edit-button:hover { text-decoration: underline; }
    button.delete-button { background-color: #f44336; color: white; border: none; padding: 5px 10px; border-radius: 3px; cursor: pointer; }
    button.delete-button:hover { background-color: #d32f2f; }
    form { display: inline; }

    .status {
    font-weight: bold;
    padding: 5px 10px;
    border-radius: 5px;
    color: white;
    display: inline-block;
    }

    .status-deployed { background-color: #4CAF50; } /* green */
    .status-instorage { background-color: #ff9800; }     /* orange */
    .status-underrepair { background-color: #f44336; }    /* red */

    .card-total { background: #222; color: #fff; padding: 15px 20px; border-radius: 8px; margin-bottom: 15px; font-size: 18px; font-weight: bold; width: fit-content;}
    .search-box input { padding: 8px; width: 250px; border: 1px solid #ccc; border-radius: 5px;}
    .search-box button {padding: 8px 12px; border: none; background: #2196F3; color: white; border-radius: 5px; cursor: pointer;}
    .search-box button:hover {background: #1976D2;}

    .clear-btn { margin-left: 10px; padding: 8px 12px; background: #777; color: white; border-radius: 5px; text-decoration: none;}
    .clear-btn:hover {background: #555;}
    .alert {
        background-color: #4CAF50; /* green */
        color: white;
        padding: 10px 15px;
        border-radius: 5px;
        margin-bottom: 15px;
        font-weight: bold;
    }

    .cards-container {
        display: flex;
        gap: 15px; /* space between cards */
        flex-wrap: wrap;
        margin-bottom: 20px;
    }

    .card-total {
        background-color: #000000;
        border: 1px solid #ddd;
        padding: 15px 20px;
        border-radius: 5px;
        font-weight: bold;
        min-width: 150px;
        text-align: center;
        box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    }

    .card-total:nth-child(3) { background-color: #4CAF50; color: white; }   /* Deployed */
    .card-total:nth-child(4) { background-color: #ff9800; color: white; }   /* In Storage */
    .card-total:nth-child(5) { background-color: #f44336; color: white; }   /* Under Repair */
</style>

<h2>Assets List</h2>

<a href="add.php" class="add-button">Add New Asset</a>

<div class="cards-container">
    <div class="card-total">📦 Total Assets: <?= isset($total['total_assets']) ? (int)$total['total_assets'] : 0 ?></div>
    <div class="card-total">💰 Total Value: <?= isset($total['total_value']) ? number_format((float)$total['total_value'], 2) : '0.00' ?> MAD</div>
    <div class="card-total">✅ Deployed: <?= $statusTotals['Deployed'] ?? 0 ?></div>
    <div class="card-total">📥 In Storage: <?= $statusTotals['In Storage'] ?? 0 ?></div>
    <div class="card-total">🛠️ Under Repair: <?= $statusTotals['Under Repair'] ?? 0 ?></div>
</div>

<form method="GET" class="search-box">
    <input type="text" name="search" id="searchInput"
           placeholder="🔍 Search by name or serial..."
           value="<?= $_GET['search'] ?? '' ?>">

    <button type="submit">Search</button>

    <?php if (!empty($_GET['search'])): ?>
        <a href="read.php" class="clear-btn">Clear</a>
    <?php endif; ?>
</form>

<?php if ($alert): ?>
    <div class="alert"><?= $alert ?></div>
<?php endif; ?>

<table border="0" cellpadding="8" cellspacing="0">
    <tr>
        <th>ID</th>
        <th>Serial Number</th>
        <th>Device Name</th>
        <th>Price</th>
        <th>Status</th>
        <th>Category ID</th>
        <th>Actions</th>
    </tr>

<?php foreach ($assets as $asset): ?>
    <tr>
        <td><?= $asset['id'] ?></td>
        <td><?= $asset['serial_number'] ?></td>
        <td><?= $asset['device_name'] ?></td>
        <td><?= $asset['price'] ?></td>
        <?php
        $status = strtolower(trim($asset['status']));

        $class = match($status) {
            'deployed' => 'status-deployed',
            'in storage' => 'status-instorage',
            'under repair' => 'status-underrepair',
            default => ''
        };
        ?>

        <td>
            <span class="status <?= $class ?>">
                <?= $asset['status'] ?>
            </span>
        </td>
        <td><?= $asset['category_name'] ?? 'Unknown' ?></td>
        <td>
            <a href="update_form.php?id=<?= $asset['id'] ?>" class="edit-button">Edit</a>
            <form action="delete.php" method="POST">
                <input type="hidden" name="id" value="<?= $asset['id'] ?>">
                <button type="submit" class="delete-button" onclick="return confirm('Are you sure?')">Delete</button>
            </form>
        </td>
    </tr>
<?php endforeach; ?>
</table>