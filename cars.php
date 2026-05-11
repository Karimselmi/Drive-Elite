<?php
require_once 'config/db.php';
require_once 'includes/functions.php';
$pageTitle = 'Our Fleet — DriveElite';

$category = sanitize($conn, $_GET['category'] ?? '');
$brand    = sanitize($conn, $_GET['brand'] ?? '');
$maxPrice = (int)($_GET['max_price'] ?? 0);
$sort     = sanitize($conn, $_GET['sort'] ?? 'price_per_day ASC');

// Allowed sorts
$allowedSorts = ['price_per_day ASC', 'price_per_day DESC', 'name ASC', 'year DESC'];
if (!in_array($sort, $allowedSorts)) $sort = 'price_per_day ASC';

// Build query
$where = ["1=1"];
if ($category) $where[] = "category = '$category'";
if ($brand)    $where[] = "brand = '$brand'";
if ($maxPrice) $where[] = "price_per_day <= $maxPrice";
$whereStr = implode(' AND ', $where);

$cars = $conn->query("SELECT * FROM cars WHERE $whereStr ORDER BY $sort");

// Get distinct brands
$brands = $conn->query("SELECT DISTINCT brand FROM cars ORDER BY brand");
?>
<?php include 'includes/header.php'; ?>

<!-- PAGE HERO -->
<div class="page-hero">
    <div class="page-hero-content">
        <div class="page-hero-tag">◈ Our Collection</div>
        <h1 class="page-hero-title">The Fleet</h1>
        <p class="page-hero-sub">Hand-picked vehicles. Every category. Every budget.</p>
    </div>
</div>

<!-- FILTERS -->
<div class="filters-bar">
    <button class="filter-btn <?= !$category ? 'active' : '' ?>"
            onclick="location.href='cars.php'" data-filter="all">All</button>
    <button class="filter-btn <?= $category==='economy' ? 'active' : '' ?>"
            onclick="location.href='cars.php?category=economy'" data-filter="economy">Economy</button>
    <button class="filter-btn <?= $category==='standard' ? 'active' : '' ?>"
            onclick="location.href='cars.php?category=standard'" data-filter="standard">Standard</button>
    <button class="filter-btn <?= $category==='luxury' ? 'active' : '' ?>"
            onclick="location.href='cars.php?category=luxury'" data-filter="luxury">Luxury</button>
    <button class="filter-btn <?= $category==='suv' ? 'active' : '' ?>"
            onclick="location.href='cars.php?category=suv'" data-filter="suv">SUV</button>
    <button class="filter-btn <?= $category==='sports' ? 'active' : '' ?>"
            onclick="location.href='cars.php?category=sports'" data-filter="sports">Sports</button>

    <div class="filter-search">
        <input type="text" id="carSearch" placeholder="🔍 Search car...">
        <form method="GET">
            <?php if($category): ?><input type="hidden" name="category" value="<?= htmlspecialchars($category) ?>"><?php endif; ?>
            <select name="sort" class="form-control" onchange="this.form.submit()" style="height:38px;font-size:0.85rem">
                <option value="price_per_day ASC" <?= $sort==='price_per_day ASC'?'selected':'' ?>>Price ↑</option>
                <option value="price_per_day DESC" <?= $sort==='price_per_day DESC'?'selected':'' ?>>Price ↓</option>
                <option value="name ASC" <?= $sort==='name ASC'?'selected':'' ?>>Name A-Z</option>
                <option value="year DESC" <?= $sort==='year DESC'?'selected':'' ?>>Newest</option>
            </select>
        </form>
    </div>
</div>

<!-- CARS GRID -->
<div class="page-content">
    <?php
    $rows = $cars->fetch_all(MYSQLI_ASSOC);
    if (empty($rows)):
    ?>
    <div class="no-cars">
        <i class="fa fa-car"></i>
        <h3>No cars found</h3>
        <p>Try adjusting your filters</p>
        <a href="cars.php" class="btn-primary" style="margin-top:16px">Clear Filters</a>
    </div>
    <?php else: ?>
    <p style="color:var(--text-secondary);font-size:0.875rem;margin-bottom:24px">
        Showing <strong style="color:var(--text-primary)"><?= count($rows) ?></strong> vehicles
    </p>
    <div class="cars-grid">
        <?php foreach ($rows as $car): ?>
        <div class="car-card" data-category="<?= htmlspecialchars($car['category']) ?>">
            <div class="car-img-wrap">
                <span class="car-badge badge-<?= $car['status'] ?>"><?= ucfirst($car['status']) ?></span>
                <span class="car-badge" style="left:auto;right:12px;background:var(--accent-dim);color:var(--accent);border:1px solid var(--border-accent)">
                    <?= ucfirst($car['category']) ?>
                </span>
                <img src="/car-rental/assets/images/<?= htmlspecialchars($car['image']) ?>"
                     onerror="this.src='/car-rental/assets/images/car-placeholder.svg'"
                     alt="<?= htmlspecialchars($car['name']) ?>">
            </div>
            <div class="car-info">
                <div class="car-brand"><?= htmlspecialchars($car['brand']) ?> · <?= $car['year'] ?></div>
                <div class="car-name"><?= htmlspecialchars($car['name']) ?></div>
                <div class="car-specs">
                    <div class="car-spec"><i class="fa fa-gas-pump"></i><?= ucfirst($car['fuel_type']) ?></div>
                    <div class="car-spec"><i class="fa fa-cogs"></i><?= ucfirst($car['transmission']) ?></div>
                    <div class="car-spec"><i class="fa fa-users"></i><?= $car['seats'] ?> Seats</div>
                </div>
                <div class="car-footer">
                    <div class="car-price"><?= number_format($car['price_per_day'], 0) ?> <span>DT/day</span></div>
                    <a href="car.php?id=<?= $car['id'] ?>" class="btn-view">View →</a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>