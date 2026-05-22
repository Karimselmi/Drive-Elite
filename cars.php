<?php
require_once 'config/db.php';
require_once 'includes/functions.php';

$pageTitle = 'Our Fleet — DriveElite';

$category = trim($_GET['category'] ?? '');
$brand    = trim($_GET['brand'] ?? '');
$maxPrice = (int)($_GET['max_price'] ?? 0);
$sort     = $_GET['sort'] ?? 'price_per_day ASC';


$allowedSorts = [
    'price_per_day ASC',
    'price_per_day DESC',
    'name ASC',
    'year DESC'
];

if (!in_array($sort, $allowedSorts)) {
    $sort = 'price_per_day ASC';
}


$where = [];
$params = [];

if ($category !== '') {
    $where[] = "category = ?";
    $params[] = $category;
}

if ($brand !== '') {
    $where[] = "brand = ?";
    $params[] = $brand;
}

if ($maxPrice > 0) {
    $where[] = "price_per_day <= ?";
    $params[] = $maxPrice;
}

$whereSql = $where ? "WHERE " . implode(" AND ", $where) : "";


$sql = "SELECT * FROM cars $whereSql ORDER BY $sort";
$stmt = $conn->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);


$brandsStmt = $conn->query("SELECT DISTINCT brand FROM cars ORDER BY brand");
$brands = $brandsStmt->fetchAll(PDO::FETCH_ASSOC);

include 'includes/header.php';
?>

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
            onclick="location.href='cars.php'">All</button>

    <button class="filter-btn <?= $category==='economy' ? 'active' : '' ?>"
            onclick="location.href='cars.php?category=economy'">Economy</button>

    <button class="filter-btn <?= $category==='standard' ? 'active' : '' ?>"
            onclick="location.href='cars.php?category=standard'">Standard</button>

    <button class="filter-btn <?= $category==='luxury' ? 'active' : '' ?>"
            onclick="location.href='cars.php?category=luxury'">Luxury</button>

    <button class="filter-btn <?= $category==='suv' ? 'active' : '' ?>"
            onclick="location.href='cars.php?category=suv'">SUV</button>

    <button class="filter-btn <?= $category==='sports' ? 'active' : '' ?>"
            onclick="location.href='cars.php?category=sports'">Sports</button>
</div>

<!-- CARS GRID -->
<div class="page-content">

<?php if (empty($rows)): ?>
    <div class="no-cars">
        <i class="fa fa-car"></i>
        <h3>No cars found</h3>
        <p>Try adjusting your filters</p>
        <a href="cars.php" class="btn-primary">Clear Filters</a>
    </div>

<?php else: ?>

    <p style="color:var(--text-secondary);font-size:0.875rem;margin-bottom:24px">
        Showing <strong><?= count($rows) ?></strong> vehicles
    </p>

    <div class="cars-grid">
        <?php foreach ($rows as $car): ?>
        <div class="car-card">
            <div class="car-img-wrap">
                <span class="car-badge badge-<?= htmlspecialchars($car['status']) ?>">
                    <?= ucfirst($car['status']) ?>
                </span>

                <img src="/car-rental/assets/images/<?= htmlspecialchars($car['image']) ?>"
                     onerror="this.src='/car-rental/assets/images/car-placeholder.svg'"
                     alt="<?= htmlspecialchars($car['name']) ?>">
            </div>

            <div class="car-info">
                <div class="car-brand">
                    <?= htmlspecialchars($car['brand']) ?> · <?= $car['year'] ?>
                </div>

                <div class="car-name">
                    <?= htmlspecialchars($car['name']) ?>
                </div>

                <div class="car-specs">
                    <div class="car-spec">
                        <i class="fa fa-gas-pump"></i> <?= ucfirst($car['fuel_type']) ?>
                    </div>
                    <div class="car-spec">
                        <i class="fa fa-cogs"></i> <?= ucfirst($car['transmission']) ?>
                    </div>
                    <div class="car-spec">
                        <i class="fa fa-users"></i> <?= $car['seats'] ?> Seats
                    </div>
                </div>

                <div class="car-footer">
                    <div class="car-price">
                        <?= number_format($car['price_per_day'], 0) ?> <span>DT/day</span>
                    </div>
                    <a href="car.php?id=<?= $car['id'] ?>" class="btn-view">View →</a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

<?php endif; ?>

</div>

<?php include 'includes/footer.php'; ?>