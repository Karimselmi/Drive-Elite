<?php
require_once '../config/db.php';
require_once __DIR__ . '/../includes/functions.php';

requireAdmin();

$pageTitle = 'Admin Dashboard — DriveElite';


$stats = [

    'cars' => $conn
        ->query("SELECT COUNT(*) as c FROM cars")
        ->fetch()['c'],

    'users' => $conn
        ->query("SELECT COUNT(*) as c FROM users WHERE role='user'")
        ->fetch()['c'],

    'res' => $conn
        ->query("SELECT COUNT(*) as c FROM reservations")
        ->fetch()['c'],

    'revenue' => $conn
        ->query("
            SELECT COALESCE(SUM(total_price),0) as s
            FROM reservations
            WHERE status != 'cancelled'
        ")
        ->fetch()['s'],
];


$stmt = $conn->query("
    SELECT
        r.*,
        u.name as user_name,
        c.name as car_name
    FROM reservations r
    JOIN users u ON u.id = r.user_id
    JOIN cars c ON c.id = r.car_id
    ORDER BY r.created_at DESC
    LIMIT 10
");

$recentRes = $stmt->fetchAll();


if (isset($_GET['confirm'])) {

    $rid = (int)$_GET['confirm'];

    $stmt = $conn->prepare("
        UPDATE reservations
        SET status = 'confirmed'
        WHERE id = ?
    ");

    $stmt->execute([$rid]);

    flash('success', "Reservation #$rid confirmed.");

    header('Location: dashboard.php');
    exit;
}


if (isset($_GET['complete'])) {

    $rid = (int)$_GET['complete'];

    $stmt = $conn->prepare("
        UPDATE reservations
        SET status = 'completed'
        WHERE id = ?
    ");

    $stmt->execute([$rid]);

    header('Location: dashboard.php');
    exit;
}


if (isset($_GET['cancel_res'])) {

    $rid = (int)$_GET['cancel_res'];

    $stmt = $conn->prepare("
        UPDATE reservations
        SET status = 'cancelled'
        WHERE id = ?
    ");

    $stmt->execute([$rid]);

    header('Location: dashboard.php');
    exit;
}
?>
<?php include '../includes/header.php'; ?>
<link rel="stylesheet" href="/car-rental/assets/css/style.css">
<div class="admin-layout">
    <aside class="admin-sidebar">
        <div class="admin-sidebar-title">Navigation</div>
        <a href="dashboard.php" class="admin-nav-link active"><i class="fa fa-tachometer-alt" style="width:18px"></i> Dashboard</a>
        <a href="cars.php" class="admin-nav-link"><i class="fa fa-car" style="width:18px"></i> Manage Cars</a>
        <a href="add-car.php" class="admin-nav-link"><i class="fa fa-plus" style="width:18px"></i> Add New Car</a>
        <a href="reservations.php" class="admin-nav-link"><i class="fa fa-calendar" style="width:18px"></i> Reservations</a>
        <a href="users.php" class="admin-nav-link"><i class="fa fa-users" style="width:18px"></i> Users</a>
        <div class="admin-sidebar-title" style="margin-top:24px">Quick Links</div>
        <a href="../index.php" class="admin-nav-link"><i class="fa fa-globe" style="width:18px"></i> View Website</a>
        <a href="../logout.php" class="admin-nav-link" style="color:#f87171"><i class="fa fa-sign-out-alt" style="width:18px"></i> Logout</a>
    </aside>

    <main class="admin-main">
        <h1 class="admin-page-title">Dashboard</h1>

        <!-- Stats -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon gold"><i class="fa fa-car"></i></div>
                <div>
                    <div class="stat-value"><?= $stats['cars'] ?></div>
                    <div class="stat-label">Total Cars</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon blue"><i class="fa fa-users"></i></div>
                <div>
                    <div class="stat-value"><?= $stats['users'] ?></div>
                    <div class="stat-label">Registered Users</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon purple"><i class="fa fa-calendar-check"></i></div>
                <div>
                    <div class="stat-value"><?= $stats['res'] ?></div>
                    <div class="stat-label">Total Bookings</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon green"><i class="fa fa-coins"></i></div>
                <div>
                    <div class="stat-value"><?= number_format($stats['revenue'], 0) ?></div>
                    <div class="stat-label">Revenue (DT)</div>
                </div>
            </div>
        </div>

        <!-- Recent Reservations -->
        <div class="admin-table-wrap">
            <div class="admin-table-header">
                <h3>Recent Reservations</h3>
                <a href="reservations.php" class="btn-secondary" style="font-size:0.8rem;padding:6px 14px">View All</a>
            </div>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Client</th>
                        <th>Car</th>
                        <th>Dates</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentRes as $r): ?>
                    <tr>
                        <td style="color:var(--text-muted)">#<?= $r['id'] ?></td>
                        <td><?= htmlspecialchars($r['user_name']) ?></td>
                        <td><?= htmlspecialchars($r['car_name']) ?></td>
                        <td style="font-size:0.8rem">
                            <?= $r['start_date'] ?> → <?= $r['end_date'] ?>
                        </td>
                        <td style="font-family:var(--font-display);color:var(--accent)"><?= formatPrice($r['total_price']) ?></td>
                        <td><span class="status-badge status-<?= $r['status'] ?>"><?= ucfirst($r['status']) ?></span></td>
                        <td>
                            <div class="action-btns">
                                <?php if ($r['status'] === 'pending'): ?>
                                <a href="?confirm=<?= $r['id'] ?>" class="btn-edit">Confirm</a>
                                <a href="?cancel_res=<?= $r['id'] ?>" class="btn-delete" onclick="return confirmDelete('Cancel this reservation?')">Cancel</a>
                                <?php elseif ($r['status'] === 'confirmed'): ?>
                                <a href="?complete=<?= $r['id'] ?>" class="btn-edit">Complete</a>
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