<?php

require_once 'config/db.php';
require_once 'includes/functions.php';

$pageTitle = 'DriveElite — Premium Car Rental Tunisia';


$stmt = $conn->query("SELECT * FROM cars WHERE status='available' ORDER BY price_per_day DESC LIMIT 6");
$featured = $stmt->fetchAll(PDO::FETCH_ASSOC);


$totalCars = $conn->query("SELECT COUNT(*) FROM cars")->fetchColumn();
$totalUsers = $conn->query("SELECT COUNT(*) FROM users")->fetchColumn();
$totalRes = $conn->query("SELECT COUNT(*) FROM reservations")->fetchColumn();

include 'includes/header.php';
?>


<section class="hero">
    <div class="hero-bg"></div>
    <div class="hero-grid"></div>

    <div class="hero-content">
        <div class="hero-text">
            <div class="hero-tag"><span>◈</span> Tunisia's #1 Car Rental</div>

            <h1 class="hero-title">
                Drive In <span class="accent-word">Pure Style</span>
            </h1>

            <p class="hero-subtitle">
                Premium vehicles, seamless booking, unbeatable service.
                From economy to luxury — your perfect drive awaits.
            </p>

            <div class="hero-actions">
                <a href="cars.php" class="btn-primary"><i class="fa fa-car"></i> Browse Fleet</a>
                <a href="about.php" class="btn-secondary"><i class="fa fa-play"></i> Learn More</a>
            </div>

            <div class="hero-stats">
                <div class="hero-stat">
                    <div class="hero-stat-num"><?= $totalCars ?>+</div>
                    <div class="hero-stat-label">Cars Available</div>
                </div>
                <div class="hero-stat">
                    <div class="hero-stat-num"><?= $totalUsers ?>+</div>
                    <div class="hero-stat-label">Happy Clients</div>
                </div>
                <div class="hero-stat">
                    <div class="hero-stat-num"><?= $totalRes ?>+</div>
                    <div class="hero-stat-label">Trips Completed</div>
                </div>
            </div>
        </div>

        <div class="hero-visual">
            <svg viewBox="0 0 600 360" class="hero-car-img" xmlns="http://www.w3.org/2000/svg"> <!-- Stylized car illustration --> <defs> <linearGradient id="bodyGrad" x1="0%" y1="0%" x2="100%" y2="100%"> <stop offset="0%" style="stop-color:#e8c84a;stop-opacity:1" /> <stop offset="100%" style="stop-color:#b8962a;stop-opacity:1" /> </linearGradient> <linearGradient id="windshield" x1="0%" y1="0%" x2="100%" y2="100%"> <stop offset="0%" style="stop-color:#7dd3fc;stop-opacity:0.6" /> <stop offset="100%" style="stop-color:#0284c7;stop-opacity:0.3" /> </linearGradient> <filter id="shadow"> <feDropShadow dx="0" dy="8" stdDeviation="10" flood-color="rgba(232,200,74,0.3)"/> </filter> </defs> <!-- Shadow on ground --> <ellipse cx="300" cy="330" rx="220" ry="20" fill="rgba(232,200,74,0.15)"/> <!-- Body --> <path d="M80 220 L80 260 Q80 280 100 280 L500 280 Q520 280 520 260 L520 220 Z" fill="url(#bodyGrad)" filter="url(#shadow)"/> <!-- Roof / cabin --> <path d="M170 220 L200 140 Q220 120 250 118 L360 118 Q390 120 410 140 L430 220 Z" fill="url(#bodyGrad)"/> <!-- Windshield --> <path d="M215 215 L238 148 Q248 132 260 130 L340 130 Q352 132 362 148 L385 215 Z" fill="url(#windshield)" opacity="0.8"/> <!-- Front hood --> <path d="M80 220 L170 220 L170 240 L80 240 Z" fill="#c8a830"/> <!-- Rear --> <path d="M430 220 L520 220 L520 240 L430 240 Z" fill="#c8a830"/> <!-- Door lines --> <line x1="300" y1="220" x2="300" y2="275" stroke="#c8a830" stroke-width="2"/> <!-- Wheels --> <circle cx="175" cy="280" r="44" fill="#1a2030"/> <circle cx="175" cy="280" r="30" fill="#2a3040"/> <circle cx="175" cy="280" r="18" fill="#e8c84a"/> <circle cx="175" cy="280" r="8" fill="#1a2030"/> <circle cx="425" cy="280" r="44" fill="#1a2030"/> <circle cx="425" cy="280" r="30" fill="#2a3040"/> <circle cx="425" cy="280" r="18" fill="#e8c84a"/> <circle cx="425" cy="280" r="8" fill="#1a2030"/> <!-- Headlights --> <rect x="82" y="222" width="36" height="14" rx="4" fill="#fff" opacity="0.9"/> <rect x="84" y="224" width="32" height="10" rx="3" fill="#fef3c7"/> <!-- Tail lights --> <rect x="482" y="222" width="36" height="14" rx="4" fill="#ef4444" opacity="0.9"/> <!-- Door handles --> <rect x="240" y="248" width="20" height="5" rx="2" fill="#c8a830"/> <rect x="340" y="248" width="20" height="5" rx="2" fill="#c8a830"/> <!-- Trim line --> <path d="M100 240 L500 240" stroke="rgba(255,255,255,0.2)" stroke-width="1.5"/> </svg> <div class="hero-glow"></div>
        </div>
    </div>
</section>
</br></br></br>
<!-- ======= QUICK SEARCH ======= -->
<section class="search-section">
    <div class="search-box">
        <h3>⚡ Quick Search</h3>

        <form action="cars.php" method="GET" class="search-grid">
            <div class="form-group">
                <label>Category</label>
                <select name="category" class="form-control">
                    <option value="">All Categories</option>
                    <option value="economy">Economy</option>
                    <option value="standard">Standard</option>
                    <option value="luxury">Luxury</option>
                    <option value="suv">SUV</option>
                    <option value="sports">Sports</option>
                </select>
            </div>

            <div class="form-group">
                <label>Pick-up Date</label>
                <input type="date" name="start_date" class="form-control"
                       min="<?= date('Y-m-d') ?>">
            </div>

            <div class="form-group">
                <label>Return Date</label>
                <input type="date" name="end_date" class="form-control"
                       min="<?= date('Y-m-d', strtotime('+1 day')) ?>">
            </div>

            <button type="submit" class="btn-primary" style="height:48px">
                <i class="fa fa-search"></i> Search
            </button>
        </form>
    </div>
</section>

<!-- ======= FEATURED CARS ======= -->
<div class="section" style="padding-top:0">
    <div class="section-header" style="display:flex;justify-content:space-between;align-items:flex-end">
        <div>
            <div class="section-tag">— Our Fleet</div>
            <h2 class="section-title">Featured Vehicles</h2>
        </div>
        <a href="cars.php" class="btn-secondary">View All <i class="fa fa-arrow-right"></i></a>
    </div>

    <div class="cars-grid">
        <?php foreach ($featured as $car): ?>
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
                <div class="car-brand"><?= htmlspecialchars($car['brand']) ?></div>
                <div class="car-name"><?= htmlspecialchars($car['name']) ?></div>

                <div class="car-specs">
                    <div class="car-spec">
                        <i class="fa fa-gas-pump"></i>
                        <?= ucfirst($car['fuel_type'] ?? 'petrol') ?>
                    </div>
                    <div class="car-spec">
                        <i class="fa fa-cogs"></i>
                        <?= ucfirst($car['transmission'] ?? 'auto') ?>
                    </div>
                    <div class="car-spec">
                        <i class="fa fa-users"></i>
                        <?= $car['seats'] ?? 5 ?> Seats
                    </div>
                </div>

                <div class="car-footer">
                    <div class="car-price">
                        <?= number_format($car['price_per_day'], 0) ?> <span>DT/day</span>
                    </div>
                    <a href="car.php?id=<?= $car['id'] ?>" class="btn-view">View Deal</a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>