<?php
require_once 'config/db.php';
require_once __DIR__ . '/includes/functions.php';

$id = (int)($_GET['id'] ?? 0);
if (!$id) {
    header('Location: cars.php');
    exit;
}


$stmt = $conn->prepare("SELECT * FROM cars WHERE id = ?");
$stmt->execute([$id]);
$car = $stmt->fetch();

if (!$car) {
    header('Location: cars.php');
    exit;
}

$pageTitle = $car['name'] . ' — DriveElite';


$stmt = $conn->prepare("
    SELECT r.*, u.name AS user_name
    FROM reviews r
    JOIN users u ON u.id = r.user_id
    WHERE r.car_id = ?
    ORDER BY r.created_at DESC
");
$stmt->execute([$id]);
$reviews = $stmt->fetchAll();

$stmt = $conn->prepare("SELECT AVG(rating) AS avg FROM reviews WHERE car_id = ?");
$stmt->execute([$id]);
$avgRating = $stmt->fetch()['avg'];


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['rating'])) {

    requireLogin();

    $userId  = $_SESSION['user']['id'];
    $rating  = (int)$_POST['rating'];
    $comment = trim($_POST['comment'] ?? '');

    if ($rating >= 1 && $rating <= 5) {
        $stmt = $conn->prepare("
            INSERT INTO reviews (user_id, car_id, rating, comment)
            VALUES (?, ?, ?, ?)
        ");
        $stmt->execute([$userId, $id, $rating, $comment]);

        flash('success', 'Review submitted! Thank you.');
    }

    header("Location: car.php?id=$id");
    exit;
}


$today = date('Y-m-d');

$stmt = $conn->prepare("
    SELECT *
    FROM reservations
    WHERE car_id = ?
      AND status IN ('pending','confirmed')
      AND end_date >= ?
    ORDER BY start_date
");
$stmt->execute([$id, $today]);
$activeRes = $stmt->fetchAll();

include 'includes/header.php';
?>
<?php include 'includes/header.php'; ?>

<div class="car-detail-grid">
    <!-- Left: Car Info -->
    <div>
        <div class="car-detail-img">
            <img src="/car-rental/assets/images/<?= htmlspecialchars($car['image']) ?>"
                 onerror="this.src='/car-rental/assets/images/car-placeholder.svg'"
                 alt="<?= htmlspecialchars($car['name']) ?>">
        </div>
        <div class="car-detail-meta">
            <div class="car-detail-info">
                <h1><?= htmlspecialchars($car['brand']) ?></h1>
                <h2><?= htmlspecialchars($car['name']) ?></h2>
                <p class="car-detail-desc"><?= nl2br(htmlspecialchars($car['description'])) ?></p>
                <div class="car-detail-price">
                    <?= number_format($car['price_per_day'], 0) ?>
                    <span> DT / day</span>
                </div>
            </div>
            <div class="car-detail-specs" style="margin-top:24px">
                <div class="spec-item">
                    <label>Category</label>
                    <span><?= ucfirst($car['category']) ?></span>
                </div>
                <div class="spec-item">
                    <label>Fuel Type</label>
                    <span><?= ucfirst($car['fuel_type']) ?></span>
                </div>
                <div class="spec-item">
                    <label>Transmission</label>
                    <span><?= ucfirst($car['transmission']) ?></span>
                </div>
                <div class="spec-item">
                    <label>Seats</label>
                    <span><?= $car['seats'] ?> Passengers</span>
                </div>
                <div class="spec-item">
                    <label>Year</label>
                    <span><?= $car['year'] ?></span>
                </div>
                <div class="spec-item">
                    <label>Status</label>
                    <span class="car-badge badge-<?= $car['status'] ?>" style="position:static;display:inline-block"><?= ucfirst($car['status']) ?></span>
                </div>
            </div>

            <?php if ($avgRating): ?>
            <div style="display:flex;align-items:center;gap:10px;margin-top:20px">
                <span style="color:var(--accent);font-size:1.2rem">
                    <?php for ($i=1;$i<=5;$i++) echo $i <= round($avgRating) ? '★' : '☆'; ?>
                </span>
                <span style="font-weight:700"><?= number_format($avgRating, 1) ?></span>
                <span style="color:var(--text-secondary);font-size:0.875rem">
    (<?= count($reviews) ?> reviews)
</span>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Right: Booking Card -->
    <div>
        <div class="booking-card">
            <?php if ($car['status'] === 'available'): ?>
            <h3>Reserve This Car</h3>
            <?php if (!isLoggedIn()): ?>
            <div class="alert alert-info">
                <i class="fa fa-info-circle"></i>
                <span>Please <a href="login.php" style="color:var(--accent)">login</a> to reserve this car.</span>
            </div>
            <?php else: ?>
            <form action="reserve.php" method="POST" class="booking-form">
                <input type="hidden" name="car_id" value="<?= $car['id'] ?>">
                <input type="hidden" id="price_per_day" value="<?= $car['price_per_day'] ?>">
                <input type="hidden" id="total_price_input" name="total_price">

                <div class="form-group">
                    <label class="form-label">Pick-up Date</label>
                    <input type="date" id="start_date" name="start_date" class="form-control" min="<?= date('Y-m-d') ?>" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Return Date</label>
                    <input type="date" id="end_date" name="end_date" class="form-control" min="<?= date('Y-m-d', strtotime('+1 day')) ?>" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Notes (optional)</label>
                    <textarea name="notes" class="form-control" rows="3" placeholder="Any special requests..."></textarea>
                </div>

                <div class="booking-total">
                    <div class="booking-total-row">
                        <span style="color:var(--text-secondary)">Days</span>
                        <span id="daysDisplay">—</span>
                    </div>
                    <div class="booking-total-row">
                        <span style="color:var(--text-secondary)">Rate</span>
                        <span><?= number_format($car['price_per_day'], 2) ?> DT/day</span>
                    </div>
                    <div class="booking-total-row final">
                        <span>Total</span>
                        <span class="total-price" id="totalDisplay">—</span>
                    </div>
                </div>

                <button type="submit" class="btn-primary btn-full">
                    <i class="fa fa-calendar-check"></i> Confirm Reservation
                </button>
            </form>
            <?php endif; ?>

            <?php else: ?>
            <div class="alert alert-warning">
                <i class="fa fa-exclamation-triangle"></i>
                <span>This car is currently <strong><?= $car['status'] ?></strong> and not available for booking.</span>
            </div>
            <a href="cars.php" class="btn-secondary btn-full" style="margin-top:8px">
                <i class="fa fa-arrow-left"></i> Browse Available Cars
            </a>
            <?php endif; ?>
        </div>
            </br>
             <!-- Upcoming reserved dates -->
       <?php if (!empty($activeRes)): ?>
<div style="background:var(--bg-card);border:1px solid var(--border);border-radius:var(--radius-lg);padding:20px;margin-top:16px">
    <h4 style="font-size:0.85rem;text-transform:uppercase;letter-spacing:1px;color:var(--text-secondary);margin-bottom:12px">
        <i class="fa fa-calendar" style="color:var(--accent)"></i> Unavailable Dates
    </h4>

    <?php foreach ($activeRes as $r): ?>
        <div style="display:flex;justify-content:space-between;font-size:0.85rem;padding:6px 0;border-bottom:1px solid var(--border)">
            <span><?= htmlspecialchars($r['start_date']) ?></span>
            <span style="color:var(--text-secondary)">→</span>
            <span><?= htmlspecialchars($r['end_date']) ?></span>
        </div>
    <?php endforeach; ?>

</div>
<?php endif; ?>
       
    </div>
</div>


<!-- ======= REVIEWS ======= -->
<div class="reviews-section">
    <h3>Client Reviews</h3>

    <?php if (!empty($reviews)): ?>
        <div class="reviews-grid">

            <?php foreach ($reviews as $rev): ?>
                <div class="review-card">

                    <div class="review-stars">
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <?= $i <= $rev['rating'] ? '★' : '☆' ?>
                        <?php endfor; ?>
                    </div>

                    <p class="review-text">
                        <?= htmlspecialchars($rev['comment']) ?>
                    </p>

                    <div class="review-author">
                        <strong><?= htmlspecialchars($rev['user_name']) ?></strong>
                        <span style="color:var(--text-muted);font-size:0.78rem;margin-left:8px">
                            <?= date('M d, Y', strtotime($rev['created_at'])) ?>
                        </span>
                    </div>

                </div>
            <?php endforeach; ?>

        </div>
    <?php else: ?>
        <p style="color:var(--text-secondary)">No reviews yet. Be the first!</p>
    <?php endif; ?>


    <!-- Leave review form -->
    <?php if (isLoggedIn()): ?>
    <div style="background:var(--bg-card);border:1px solid var(--border);border-radius:var(--radius-lg);padding:28px;margin-top:24px;max-width:500px">
        <h4 style="margin-bottom:20px;font-size:1.1rem">Leave a Review</h4>
        <form method="POST">
            <div class="form-group">
                <label class="form-label">Rating</label>
                <div style="display:flex;gap:8px;font-size:1.8rem;cursor:pointer;margin-bottom:8px">
                    <?php for ($i=1;$i<=5;$i++): ?>
                    <span class="star-input" data-val="<?= $i ?>" style="color:var(--text-muted);transition:0.2s">★</span>
                    <?php endfor; ?>
                </div>
                <input type="hidden" id="ratingValue" name="rating" required>
            </div>
            <div class="form-group">
                <label class="form-label">Comment</label>
                <textarea name="comment" class="form-control" rows="3" placeholder="Share your experience..." required></textarea>
            </div>
            <button type="submit" class="btn-primary">Submit Review</button>
        </form>
    </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>