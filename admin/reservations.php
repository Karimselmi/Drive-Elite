<?php
require_once '../config/db.php';
require_once __DIR__ . '/../includes/functions.php';

requireAdmin();

$pageTitle = 'Reservations — Admin';


if (isset($_GET['action'], $_GET['id'])) {

    $rid = (int)$_GET['id'];
    $action = $_GET['action'];

    $allowed = ['confirmed', 'cancelled', 'completed', 'pending'];

    if (in_array($action, $allowed)) {

        $stmt = $conn->prepare("
            UPDATE reservations
            SET status = ?
            WHERE id = ?
        ");

        $stmt->execute([$action, $rid]);
    }

    header('Location: reservations.php');
    exit;
}


$status = $_GET['status'] ?? '';
$allowedStatuses = ['pending', 'confirmed', 'completed', 'cancelled'];

$where = '';
$params = [];

if ($status && in_array($status, $allowedStatuses)) {
    $where = "WHERE r.status = ?";
    $params[] = $status;
}


$sql = "
    SELECT
        r.*,
        u.name AS user_name,
        u.email AS user_email,
        c.name AS car_name,
        c.brand
    FROM reservations r
    JOIN users u ON u.id = r.user_id
    JOIN cars c ON c.id = r.car_id
    $where
    ORDER BY r.created_at DESC
";

$stmt = $conn->prepare($sql);
$stmt->execute($params);

$rows = $stmt->fetchAll();
?>
<?php include '../includes/header.php'; ?>
<link rel="stylesheet" href="/car-rental/assets/css/style.css">

<div class="admin-layout">
    <aside class="admin-sidebar">
        <div class="admin-sidebar-title">Navigation</div>
        <a href="dashboard.php" class="admin-nav-link"><i class="fa fa-tachometer-alt" style="width:18px"></i> Dashboard</a>
        <a href="cars.php" class="admin-nav-link"><i class="fa fa-car" style="width:18px"></i> Manage Cars</a>
        <a href="add-car.php" class="admin-nav-link"><i class="fa fa-plus" style="width:18px"></i> Add New Car</a>
        <a href="reservations.php" class="admin-nav-link active"><i class="fa fa-calendar" style="width:18px"></i> Reservations</a>
        <a href="users.php" class="admin-nav-link"><i class="fa fa-users" style="width:18px"></i> Users</a>
        <div class="admin-sidebar-title" style="margin-top:24px">Quick Links</div>
        <a href="../index.php" class="admin-nav-link"><i class="fa fa-globe" style="width:18px"></i> View Website</a>
        <a href="../logout.php" class="admin-nav-link" style="color:#f87171"><i class="fa fa-sign-out-alt" style="width:18px"></i> Logout</a>
    </aside>

    <main class="admin-main">
        <h1 class="admin-page-title">Reservations</h1>

        <!-- Filter tabs -->
        <div style="display:flex;gap:8px;margin-bottom:24px;flex-wrap:wrap">
            <?php foreach ([''=>'All','pending'=>'Pending','confirmed'=>'Confirmed','completed'=>'Completed','cancelled'=>'Cancelled'] as $val => $label): ?>
            <a href="?status=<?= $val ?>"
               class="filter-btn <?= $status === $val ? 'active' : '' ?>"
               style="text-decoration:none"><?= $label ?></a>
            <?php endforeach; ?>
        </div>

        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Client</th>
                        <th>Car</th>
                        <th>Pick-up</th>
                        <th>Return</th>
                        <th>Days</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($rows)): ?>
                    <tr><td colspan="9" style="text-align:center;padding:40px;color:var(--text-secondary)">No reservations found.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($rows as $r): ?>
                    <tr>
                        <td style="color:var(--text-muted)">#<?= $r['id'] ?></td>
                        <td>
                            <div style="font-weight:600"><?= htmlspecialchars($r['user_name']) ?></div>
                            <div style="font-size:0.78rem;color:var(--text-secondary)"><?= htmlspecialchars($r['user_email']) ?></div>
                        </td>
                        <td>
                            <div style="font-weight:600"><?= htmlspecialchars($r['car_name']) ?></div>
                            <div style="font-size:0.78rem;color:var(--text-secondary)"><?= htmlspecialchars($r['brand']) ?></div>
                        </td>
                        <td><?= $r['start_date'] ?></td>
                        <td><?= $r['end_date'] ?></td>
                        <td><?= calcDays($r['start_date'],$r['end_date']) ?></td>
                        <td style="font-family:var(--font-display);color:var(--accent)"><?= formatPrice($r['total_price']) ?></td>
                        <td><span class="status-badge status-<?= $r['status'] ?>"><?= ucfirst($r['status']) ?></span></td>
                        <td>
                            <div class="action-btns">
                                <?php if ($r['status'] === 'pending'): ?>
                                    <a href="?action=confirmed&id=<?= $r['id'] ?>" class="btn-edit">Confirm</a>
                                    <a href="?action=cancelled&id=<?= $r['id'] ?>" class="btn-delete" onclick="return confirmDelete('Cancel this reservation?')">Cancel</a>
                                <?php elseif ($r['status'] === 'confirmed'): ?>
                                    <a href="?action=completed&id=<?= $r['id'] ?>" class="btn-edit">Complete</a>
                                    <a href="?action=cancelled&id=<?= $r['id'] ?>" class="btn-delete" onclick="return confirmDelete('Cancel?')">Cancel</a>
                                <?php else: ?>
                                    <span style="color:var(--text-muted);font-size:0.8rem">—</span>
                                <?php endif; ?>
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
