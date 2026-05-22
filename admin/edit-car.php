<?php
require_once '../config/db.php';
require_once __DIR__ . '/../includes/functions.php';

requireAdmin();

$pageTitle = 'Edit Car — Admin';

$id = (int)($_GET['id'] ?? 0);

if (!$id) {
    header('Location: cars.php');
    exit;
}


$stmt = $conn->prepare("SELECT * FROM cars WHERE id = ?");
$stmt->execute([$id]);
$car = $stmt->fetch();

if (!$car) {
    flash('error', 'Car not found.');
    header('Location: cars.php');
    exit;
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name         = trim($_POST['name']);
    $brand        = trim($_POST['brand']);
    $model        = trim($_POST['model']);
    $year         = (int)$_POST['year'];
    $price        = (float)$_POST['price_per_day'];
    $category     = trim($_POST['category']);
    $fuel         = trim($_POST['fuel_type']);
    $transmission = trim($_POST['transmission']);
    $seats        = ((int)$_POST['seats']);
    $status       = trim($_POST['status']);
    $description  = trim($_POST['description']);

    if (!$name || !$brand || $price <= 0) {
        $errors[] = 'Name, brand and price are required.';
    }

    
    $imageName = $car['image'];

    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {

        $allowed = ['image/jpeg','image/png','image/webp','image/gif'];

        if (in_array($_FILES['image']['type'], $allowed) &&
            $_FILES['image']['size'] <= 5 * 1024 * 1024) {

            $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);

            $imageName = strtolower(str_replace(' ', '-', $name))
                . '-' . time() . '.' . $ext;

            move_uploaded_file(
                $_FILES['image']['tmp_name'],
                '../assets/images/' . $imageName
            );
        }
    }

    if (empty($errors)) {

        try {

            $stmt = $conn->prepare("
                UPDATE cars SET
                    name = ?,
                    brand = ?,
                    model = ?,
                    year = ?,
                    price_per_day = ?,
                    image = ?,
                    category = ?,
                    fuel_type = ?,
                    transmission = ?,
                    seats = ?,
                    status = ?,
                    description = ?
                WHERE id = ?
            ");

            $stmt->execute([
                $name,
                $brand,
                $model,
                $year,
                $price,
                $imageName,
                $category,
                $fuel,
                $transmission,
                $seats,
                $status,
                $description,
                $id
            ]);

            flash('success', "Car '$name' updated.");
            header('Location: cars.php');
            exit;

        } catch (PDOException $e) {
            $errors[] = 'Update failed: ' . $e->getMessage();
        }
    }

    
    $car = array_merge($car, $_POST);
}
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
        <div style="display:flex;align-items:center;gap:16px;margin-bottom:32px">
            <a href="cars.php" style="color:var(--text-secondary);text-decoration:none"><i class="fa fa-arrow-left"></i></a>
            <h1 class="admin-page-title" style="margin:0">Edit Car #<?= $id ?></h1>
        </div>

        <?php foreach ($errors as $e): ?>
        <div class="alert alert-danger"><i class="fa fa-exclamation-circle"></i> <?= htmlspecialchars($e) ?></div>
        <?php endforeach; ?>

        <form method="POST" enctype="multipart/form-data">
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:32px">
                <div>
                    <div style="background:var(--bg-card);border:1px solid var(--border);border-radius:var(--radius-lg);padding:28px;margin-bottom:24px">
                        <h3 style="font-size:1rem;margin-bottom:20px;color:var(--accent)">Basic Information</h3>
                        <div class="form-group">
                            <label class="form-label">Car Name *</label>
                            <input type="text" name="name" class="form-control" required value="<?= htmlspecialchars($car['name']) ?>">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Brand *</label>
                            <input type="text" name="brand" class="form-control" required value="<?= htmlspecialchars($car['brand']) ?>">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Model</label>
                            <input type="text" name="model" class="form-control" value="<?= htmlspecialchars($car['model'] ?? '') ?>">
                        </div>
                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
                            <div class="form-group">
                                <label class="form-label">Year</label>
                                <input type="number" name="year" class="form-control" value="<?= $car['year'] ?>" min="1990" max="<?= date('Y')+1 ?>">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Seats</label>
                                <select name="seats" class="form-control">
                                    <?php foreach ([2,4,5,7,8,9] as $s): ?>
                                    <option value="<?= $s ?>" <?= $car['seats'] == $s ? 'selected':'' ?>><?= $s ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control" rows="4"><?= htmlspecialchars($car['description'] ?? '') ?></textarea>
                        </div>
                    </div>

                    <div style="background:var(--bg-card);border:1px solid var(--border);border-radius:var(--radius-lg);padding:28px">
                        <h3 style="font-size:1rem;margin-bottom:16px;color:var(--accent)">Car Image</h3>
                        <?php if ($car['image']): ?>
                        <img id="carImgPreview" src="../assets/images/<?= htmlspecialchars($car['image']) ?>"
                             onerror="this.src='../assets/images/car-placeholder.svg'"
                             style="max-width:100%;max-height:180px;border-radius:8px;object-fit:cover;margin-bottom:12px;display:block">
                        <?php else: ?>
                        <img id="carImgPreview" style="display:none;max-width:100%;max-height:180px;margin-bottom:12px">
                        <?php endif; ?>
                        <input type="file" id="carImgUpload" name="image" accept="image/*">
                        <p style="font-size:0.78rem;color:var(--text-muted);margin-top:8px">Leave empty to keep current image.</p>
                    </div>
                </div>

                <div>
                    <div style="background:var(--bg-card);border:1px solid var(--border);border-radius:var(--radius-lg);padding:28px;margin-bottom:24px">
                        <h3 style="font-size:1rem;margin-bottom:20px;color:var(--accent)">Specifications</h3>
                        <div class="form-group">
                            <label class="form-label">Category</label>
                            <select name="category" class="form-control">
                                <?php foreach (['economy','standard','luxury','suv','sports'] as $cat): ?>
                                <option value="<?= $cat ?>" <?= $car['category']===$cat?'selected':'' ?>><?= ucfirst($cat) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Fuel Type</label>
                            <select name="fuel_type" class="form-control">
                                <?php foreach (['petrol','diesel','electric','hybrid'] as $f): ?>
                                <option value="<?= $f ?>" <?= $car['fuel_type']===$f?'selected':'' ?>><?= ucfirst($f) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Transmission</label>
                            <select name="transmission" class="form-control">
                                <option value="automatic" <?= $car['transmission']==='automatic'?'selected':'' ?>>Automatic</option>
                                <option value="manual"    <?= $car['transmission']==='manual'?'selected':'' ?>>Manual</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-control">
                                <?php foreach (['available','maintenance','rented'] as $st): ?>
                                <option value="<?= $st ?>" <?= $car['status']===$st?'selected':'' ?>><?= ucfirst($st) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div style="background:var(--bg-card);border:1px solid var(--border);border-radius:var(--radius-lg);padding:28px">
                        <h3 style="font-size:1rem;margin-bottom:20px;color:var(--accent)">Pricing</h3>
                        <div class="form-group">
                            <label class="form-label">Price Per Day (DT)</label>
                            <div class="input-wrap">
                                <i class="fa fa-coins input-icon"></i>
                                <input type="number" name="price_per_day" class="form-control" step="0.01" min="1" required value="<?= $car['price_per_day'] ?>">
                            </div>
                        </div>
                    </div>
                    <div style="display:flex;gap:12px;margin-top:24px">
                        <button type="submit" class="btn-primary" style="flex:1;justify-content:center"><i class="fa fa-save"></i> Save Changes</button>
                        <a href="cars.php" class="btn-secondary" style="padding:14px 24px">Cancel</a>
                    </div>
                </div>
            </div>
        </form>
    </main>
</div>
<?php include '../includes/footer.php'; ?>
