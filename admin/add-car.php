<?php
require_once '../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();
$pageTitle = 'Add New Car — Admin';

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
    $seats        = (int)$_POST['seats'];
    $status       = trim($_POST['status']);
    $description  = trim($_POST['description']);

    if (!$name)  $errors[] = 'Car name is required.';
    if (!$brand) $errors[] = 'Brand is required.';
    if ($price <= 0) $errors[] = 'Valid price is required.';

    
    $imageName = 'car-placeholder.svg';

    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {

        $allowed = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];

        if (!in_array($_FILES['image']['type'], $allowed)) {

            $errors[] = 'Image must be JPG, PNG, WEBP, or GIF.';

        } elseif ($_FILES['image']['size'] > 5 * 1024 * 1024) {

            $errors[] = 'Image must be under 5MB.';

        } else {

            $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);

            $imageName = strtolower(str_replace(' ', '-', $name))
                . '-' . time() . '.' . $ext;

            $dest = '../assets/images/' . $imageName;

            if (!move_uploaded_file($_FILES['image']['tmp_name'], $dest)) {

                $errors[] = 'Failed to upload image.';
                $imageName = 'car-placeholder.svg';
            }
        }
    }

    if (empty($errors)) {

        try {

            $stmt = $conn->prepare("
                INSERT INTO cars (
                    name,
                    brand,
                    model,
                    year,
                    price_per_day,
                    image,
                    category,
                    fuel_type,
                    transmission,
                    seats,
                    status,
                    description
                )
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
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
                $description
            ]);

            flash('success', "Car '$name' added successfully!");

            header('Location: cars.php');
            exit;

        } catch (PDOException $e) {

            $errors[] = 'Database error: ' . $e->getMessage();
        }
    }
}
?>
<?php include '../includes/header.php'; ?>
<link rel="stylesheet" href="/car-rental/assets/css/style.css">

<div class="admin-layout">
    <aside class="admin-sidebar">
        <div class="admin-sidebar-title">Navigation</div>
        <a href="dashboard.php" class="admin-nav-link"><i class="fa fa-tachometer-alt" style="width:18px"></i> Dashboard</a>
        <a href="cars.php" class="admin-nav-link"><i class="fa fa-car" style="width:18px"></i> Manage Cars</a>
        <a href="add-car.php" class="admin-nav-link active"><i class="fa fa-plus" style="width:18px"></i> Add New Car</a>
        <a href="reservations.php" class="admin-nav-link"><i class="fa fa-calendar" style="width:18px"></i> Reservations</a>
        <a href="users.php" class="admin-nav-link"><i class="fa fa-users" style="width:18px"></i> Users</a>
        <div class="admin-sidebar-title" style="margin-top:24px">Quick Links</div>
        <a href="../index.php" class="admin-nav-link"><i class="fa fa-globe" style="width:18px"></i> View Website</a>
        <a href="../logout.php" class="admin-nav-link" style="color:#f87171"><i class="fa fa-sign-out-alt" style="width:18px"></i> Logout</a>
    </aside>

    <main class="admin-main">
        <div style="display:flex;align-items:center;gap:16px;margin-bottom:32px">
            <a href="cars.php" style="color:var(--text-secondary);text-decoration:none"><i class="fa fa-arrow-left"></i></a>
            <h1 class="admin-page-title" style="margin:0">Add New Car</h1>
        </div>

        <?php foreach ($errors as $e): ?>
        <div class="alert alert-danger"><i class="fa fa-exclamation-circle"></i> <?= htmlspecialchars($e) ?></div>
        <?php endforeach; ?>

        <form method="POST" enctype="multipart/form-data">
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:32px">
                <!-- Left Column -->
                <div>
                    <div style="background:var(--bg-card);border:1px solid var(--border);border-radius:var(--radius-lg);padding:28px;margin-bottom:24px">
                        <h3 style="font-size:1rem;margin-bottom:20px;color:var(--accent)">Basic Information</h3>
                        <div class="form-group">
                            <label class="form-label">Car Name *</label>
                            <input type="text" name="name" class="form-control" placeholder="e.g. Model 3" required
                                   value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Brand *</label>
                            <input type="text" name="brand" class="form-control" placeholder="e.g. Tesla" required
                                   value="<?= htmlspecialchars($_POST['brand'] ?? '') ?>">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Model</label>
                            <input type="text" name="model" class="form-control" placeholder="e.g. Long Range"
                                   value="<?= htmlspecialchars($_POST['model'] ?? '') ?>">
                        </div>
                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
                            <div class="form-group">
                                <label class="form-label">Year</label>
                                <input type="number" name="year" class="form-control" placeholder="2024"
                                       min="1990" max="<?= date('Y')+1 ?>"
                                       value="<?= htmlspecialchars($_POST['year'] ?? date('Y')) ?>">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Seats</label>
                                <select name="seats" class="form-control">
                                    <?php foreach ([2,4,5,7,8,9] as $s): ?>
                                    <option value="<?= $s ?>" <?= ($_POST['seats'] ?? 5) == $s ? 'selected' : '' ?>><?= $s ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control" rows="4" placeholder="Describe this car..."><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>
                        </div>
                    </div>

                    <!-- Image upload -->
                    <div style="background:var(--bg-card);border:1px solid var(--border);border-radius:var(--radius-lg);padding:28px">
                        <h3 style="font-size:1rem;margin-bottom:20px;color:var(--accent)">Car Image</h3>
                        <div style="border:2px dashed var(--border);border-radius:var(--radius);padding:32px;text-align:center;margin-bottom:16px;transition:all 0.2s"
                             ondragover="this.style.borderColor='var(--accent)'" ondragleave="this.style.borderColor='var(--border)'">
                            <img id="carImgPreview" src="" style="display:none;max-width:100%;max-height:200px;border-radius:8px;margin-bottom:12px;object-fit:cover">
                            <i class="fa fa-cloud-upload-alt" style="font-size:2rem;color:var(--text-muted);margin-bottom:12px;display:block"></i>
                            <p style="color:var(--text-secondary);font-size:0.875rem;margin-bottom:12px">Drag & drop or click to upload</p>
                            <input type="file" id="carImgUpload" name="image" accept="image/*" style="display:none">
                            <button type="button" onclick="document.getElementById('carImgUpload').click()"
                                    class="btn-secondary" style="font-size:0.85rem;padding:8px 20px">
                                Choose Image
                            </button>
                        </div>
                        <p style="font-size:0.78rem;color:var(--text-muted)">JPG, PNG, WEBP or GIF. Max 5MB.</p>
                    </div>
                </div>

                <!-- Right Column -->
                <div>
                    <div style="background:var(--bg-card);border:1px solid var(--border);border-radius:var(--radius-lg);padding:28px;margin-bottom:24px">
                        <h3 style="font-size:1rem;margin-bottom:20px;color:var(--accent)">Specifications</h3>
                        <div class="form-group">
                            <label class="form-label">Category *</label>
                            <select name="category" class="form-control" required>
                                <option value="economy" <?= ($_POST['category']??'')=='economy'?'selected':'' ?>>Economy</option>
                                <option value="standard" <?= ($_POST['category']??'')=='standard'?'selected':'' ?>>Standard</option>
                                <option value="luxury" <?= ($_POST['category']??'')=='luxury'?'selected':'' ?>>Luxury</option>
                                <option value="suv" <?= ($_POST['category']??'')=='suv'?'selected':'' ?>>SUV</option>
                                <option value="sports" <?= ($_POST['category']??'')=='sports'?'selected':'' ?>>Sports</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Fuel Type</label>
                            <select name="fuel_type" class="form-control">
                                <option value="petrol">Petrol</option>
                                <option value="diesel">Diesel</option>
                                <option value="electric">Electric</option>
                                <option value="hybrid">Hybrid</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Transmission</label>
                            <select name="transmission" class="form-control">
                                <option value="automatic">Automatic</option>
                                <option value="manual">Manual</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-control">
                                <option value="available">Available</option>
                                <option value="maintenance">Maintenance</option>
                                <option value="rented">Rented</option>
                            </select>
                        </div>
                    </div>

                    <div style="background:var(--bg-card);border:1px solid var(--border);border-radius:var(--radius-lg);padding:28px">
                        <h3 style="font-size:1rem;margin-bottom:20px;color:var(--accent)">Pricing</h3>
                        <div class="form-group">
                            <label class="form-label">Price Per Day (DT) *</label>
                            <div class="input-wrap">
                                <i class="fa fa-coins input-icon"></i>
                                <input type="number" name="price_per_day" class="form-control"
                                       placeholder="0.00" step="0.01" min="1" required
                                       value="<?= htmlspecialchars($_POST['price_per_day'] ?? '') ?>">
                            </div>
                        </div>
                        <div style="background:var(--accent-dim);border:1px solid var(--border-accent);border-radius:var(--radius);padding:16px;margin-top:16px">
                            <p style="font-size:0.8rem;color:var(--accent);font-weight:600;margin-bottom:8px">Pricing Guide</p>
                            <p style="font-size:0.78rem;color:var(--text-secondary)">Economy: 50–100 DT/day</p>
                            <p style="font-size:0.78rem;color:var(--text-secondary)">Standard: 90–180 DT/day</p>
                            <p style="font-size:0.78rem;color:var(--text-secondary)">Luxury: 200–400 DT/day</p>
                            <p style="font-size:0.78rem;color:var(--text-secondary)">Sports: 250–500+ DT/day</p>
                        </div>
                    </div>

                    <div style="display:flex;gap:12px;margin-top:24px">
                        <button type="submit" class="btn-primary" style="flex:1;justify-content:center">
                            <i class="fa fa-plus"></i> Add Car
                        </button>
                        <a href="cars.php" class="btn-secondary" style="padding:14px 24px">Cancel</a>
                    </div>
                </div>
            </div>
        </form>
    </main>
</div>

<?php include '../includes/footer.php'; ?>
