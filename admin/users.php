<?php
require_once '../config/db.php';
require_once __DIR__ . '/../includes/functions.php';

requireAdmin();

$pageTitle = 'Users — Admin';


if (isset($_GET['delete'])) {

    $uid = (int)$_GET['delete'];

    if ($uid !== (int)$_SESSION['user']['id']) {

        $stmt = $conn->prepare("
            DELETE FROM users
            WHERE id = ? AND role = 'user'
        ");

        $stmt->execute([$uid]);

        flash('success', 'User deleted.');

    } else {
        flash('error', "You can't delete your own account.");
    }

    header('Location: users.php');
    exit;
}


if (isset($_GET['toggle_role'])) {

    $uid = (int)$_GET['toggle_role'];

    $stmt = $conn->prepare("
        SELECT role
        FROM users
        WHERE id = ?
    ");

    $stmt->execute([$uid]);
    $u = $stmt->fetch();

    if ($u) {

        $newRole = $u['role'] === 'admin' ? 'user' : 'admin';

        $update = $conn->prepare("
            UPDATE users
            SET role = ?
            WHERE id = ?
        ");

        $update->execute([$newRole, $uid]);
    }

    header('Location: users.php');
    exit;
}


$stmt = $conn->query("
    SELECT
        u.*,
        COUNT(r.id) AS total_reservations,
        COALESCE(SUM(r.total_price),0) AS total_spent
    FROM users u
    LEFT JOIN reservations r
        ON r.user_id = u.id
        AND r.status != 'cancelled'
    GROUP BY u.id
    ORDER BY u.created_at DESC
");

$users = $stmt->fetchAll();
?>
<?php include '../includes/header.php'; ?>
<link rel="stylesheet" href="/car-rental/assets/css/style.css">

<div class="admin-layout">
    <aside class="admin-sidebar">
        <div class="admin-sidebar-title">Navigation</div>
        <a href="dashboard.php" class="admin-nav-link"><i class="fa fa-tachometer-alt" style="width:18px"></i> Dashboard</a>
        <a href="cars.php" class="admin-nav-link"><i class="fa fa-car" style="width:18px"></i> Manage Cars</a>
        <a href="add-car.php" class="admin-nav-link"><i class="fa fa-plus" style="width:18px"></i> Add New Car</a>
        <a href="reservations.php" class="admin-nav-link"><i class="fa fa-calendar" style="width:18px"></i> Reservations</a>
        <a href="users.php" class="admin-nav-link active"><i class="fa fa-users" style="width:18px"></i> Users</a>
        <div class="admin-sidebar-title" style="margin-top:24px">Quick Links</div>
        <a href="../index.php" class="admin-nav-link"><i class="fa fa-globe" style="width:18px"></i> View Website</a>
        <a href="../logout.php" class="admin-nav-link" style="color:#f87171"><i class="fa fa-sign-out-alt" style="width:18px"></i> Logout</a>
    </aside>

    <main class="admin-main">
        <h1 class="admin-page-title">Users</h1>

        <div class="admin-table-wrap">
            <div class="admin-table-header">
                <h3>All Registered Users</h3>
                <span style="font-size:0.85rem;color:var(--text-secondary)"><?= $users->num_rows ?> users</span>
            </div>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Role</th>
                        <th>Reservations</th>
                        <th>Total Spent</th>
                        <th>Joined</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $u): ?>
                    <tr>
                        <td style="color:var(--text-muted)"><?= $u['id'] ?></td>
                        <td>
                            <div style="display:flex;align-items:center;gap:10px">
                                <div style="width:32px;height:32px;background:var(--accent-dim);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:0.75rem;font-weight:700;color:var(--accent)">
                                    <?= strtoupper(substr($u['name'],0,1)) ?>
                                </div>
                                <span style="font-weight:600"><?= htmlspecialchars($u['name']) ?></span>
                            </div>
                        </td>
                        <td style="color:var(--text-secondary)"><?= htmlspecialchars($u['email']) ?></td>
                        <td style="color:var(--text-secondary)"><?= htmlspecialchars($u['phone'] ?? '—') ?></td>
                        <td>
                            <span class="status-badge <?= $u['role']==='admin' ? 'status-confirmed' : 'status-completed' ?>">
                                <?= ucfirst($u['role']) ?>
                            </span>
                        </td>
                        <td style="text-align:center"><?= $u['total_reservations'] ?></td>
                        <td style="font-family:var(--font-display);color:var(--accent)"><?= number_format($u['total_spent'],0) ?> DT</td>
                        <td style="font-size:0.8rem;color:var(--text-secondary)"><?= date('M d, Y', strtotime($u['created_at'])) ?></td>
                        <td>
                            <div class="action-btns">
                                <?php if ($u['id'] !== (int)$_SESSION['user']['id']): ?>
                                <a href="?toggle_role=<?= $u['id'] ?>" class="btn-edit" style="font-size:0.75rem">
                                    <?= $u['role']==='admin' ? 'Demote' : 'Make Admin' ?>
                                </a>
                                <a href="?delete=<?= $u['id'] ?>" class="btn-delete"
                                   onclick="return confirmDelete('Delete user <?= htmlspecialchars(addslashes($u['name'])) ?>?')">
                                    <i class="fa fa-trash"></i>
                                </a>
                                <?php else: ?>
                                <span style="font-size:0.78rem;color:var(--accent)">You</span>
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
