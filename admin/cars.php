<?php
require_once '../config/db.php';
require_once __DIR__ . '/../includes/functions.php';

requireAdmin();
$pageTitle = 'Manage Cars — Admin';


if (isset($_GET['delete'])) {

    $id = (int)$_GET['delete'];

    $stmt = $conn->prepare("DELETE FROM cars WHERE id = ?");
    $stmt->execute([$id]);

    flash('success', 'Car deleted successfully.');

    header('Location: cars.php');
    exit;
}


if (isset($_GET['toggle'])) {

    $id = (int)$_GET['toggle'];

    $stmt = $conn->prepare("SELECT status FROM cars WHERE id = ?");
    $stmt->execute([$id]);

    $car = $stmt->fetch();

    if ($car) {

        $newStatus = $car['status'] === 'available'
            ? 'maintenance'
            : 'available';

        $update = $conn->prepare("
            UPDATE cars
            SET status = ?
            WHERE id = ?
        ");

        $update->execute([$newStatus, $id]);
    }

    header('Location: cars.php');
    exit;
}


$stmt = $conn->query("SELECT * FROM cars ORDER BY id DESC");
$cars = $stmt->fetchAll();
?>
<?php include '../includes/header.php'; ?>
<link rel="stylesheet" href="/car-rental/assets/css/style.css">

<div class="admin-layout">
    <aside class="admin-sidebar">
        <div class="admin-sidebar-title">Navigation</div>
        <a href="dashboard.php" class="admin-nav-link"><i class="fa fa-tachometer-alt" style="width:18px"></i> Dashboard</a>
        <a href="cars.php" class="admin-nav-link active"><i class="fa fa-car" style="width:18px"></i> Manage Cars</a>
        <a href="add-car.php" class="admin-nav-link"><i class="fa fa-plus" style="width:18px"></i> Add New Car</a>
        <a href="reservations.php" class="admin-nav-link"><i class="fa fa-calendar" style="width:18px"></i> Reservations</a>
        <a href="users.php" class="admin-nav-link"><i class="fa fa-users" style="width:18px"></i> Users</a>
        <div class="admin-sidebar-title" style="margin-top:24px">Quick Links</div>
        <a href="../index.php" class="admin-nav-link"><i class="fa fa-globe" style="width:18px"></i> View Website</a>
        <a href="../logout.php" class="admin-nav-link" style="color:#f87171"><i class="fa fa-sign-out-alt" style="width:18px"></i> Logout</a>
    </aside>
    <main class="admin-main">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:32px">
            <h1 class="admin-page-title" style="margin:0">Manage Cars</h1>
            <a href="add-car.php" class="btn-primary"><i class="fa fa-plus"></i> Add New Car</a>
        </div>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Image</th>
                        <th>Car</th>
                        <th>Category</th>
                        <th>Price/Day</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cars as $car): ?>
                    <tr>
                        <td style="color:var(--text-muted)"><?= $car['id'] ?></td>
                        <td>
                            <img src="../assets/images/<?= htmlspecialchars($car['image']) ?>"
                                 onerror="this.src='../assets/images/car-placeholder.svg'"
                                 style="width:60px;height:40px;object-fit:cover;border-radius:6px">
                        </td>
                        <td>
                            <div style="font-weight:700"><?= htmlspecialchars($car['name']) ?></div>
                            <div style="font-size:0.8rem;color:var(--text-secondary)"><?= htmlspecialchars($car['brand']) ?> · <?= $car['year'] ?></div>
                        </td>
                        <td><span style="text-transform:capitalize"><?= $car['category'] ?></span></td>
                        <td style="font-family:var(--font-display);color:var(--accent)"><?= formatPrice($car['price_per_day']) ?></td>
                        <td><span class="status-badge status-<?= $car['status'] === 'available' ? 'confirmed' : 'pending' ?>"><?= ucfirst($car['status']) ?></span></td>
                        <td>
                            <div class="action-btns">
                                <a href="edit-car.php?id=<?= $car['id'] ?>" class="btn-edit"><i class="fa fa-edit"></i> Edit</a>
                                <a href="?toggle=<?= $car['id'] ?>" class="btn-edit" style="background:rgba(234,179,8,0.15);color:#facc15">Toggle</a>
                                <a href="?delete=<?= $car['id'] ?>" class="btn-delete" onclick="return confirmDelete('Delete this car permanently?')"><i class="fa fa-trash"></i></a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>
</div>
<?php include '../includes/footer.php'; ?>