<?php

require_once 'config/db.php';
requireLogin();

/* ── If the user hit Back or landed here directly via GET, send them home ── */
if ($_SERVER['REQUEST_METHOD'] !== 'POST' && !isset($_SESSION['booking_draft'])) {
    header('Location: cars.php');
    exit;
}


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['car_id'])) {

    $carId = (int)$_POST['car_id'];
    $start = trim($_POST['start_date'] ?? '');
    $end   = trim($_POST['end_date']   ?? '');
    $notes = trim($_POST['notes']      ?? '');

    // ── Basic validation ──────────────────────────────────────────────────
    $errors = [];

    if (!$start || !$end) {
        $errors[] = 'Please select both a pick-up and a return date.';
    } elseif (strtotime($start) < strtotime(date('Y-m-d'))) {
        $errors[] = 'Pick-up date cannot be in the past.';
    } elseif (strtotime($end) <= strtotime($start)) {
        $errors[] = 'Return date must be after pick-up date.';
    }

    // ── Fetch car ─────────────────────────────────────────────────────────
    $carRes = $conn->query("SELECT * FROM cars WHERE id=$carId AND status='available'");
    if (!$carRes || $carRes->num_rows === 0) {
        flash('error', 'That car is no longer available.');
        header('Location: cars.php');
        exit;
    }
    $car = $carRes->fetch_assoc();

    // ── Overlap check ─────────────────────────────────────────────────────
    if (empty($errors)) {
        $safeStart = $conn->real_escape_string($start);
        $safeEnd   = $conn->real_escape_string($end);
        $overlap   = $conn->query("
            SELECT id FROM reservations
            WHERE car_id = $carId
              AND status IN ('pending','confirmed')
              AND NOT (end_date < '$safeStart' OR start_date > '$safeEnd')
        ");
        if ($overlap->num_rows > 0) {
            $errors[] = 'This car is already booked for those dates. Please choose different dates.';
        }
    }

    // ── If errors, bounce back to car page with flash ─────────────────────
    if (!empty($errors)) {
        flash('error', implode(' ', $errors));
        header("Location: car.php?id=$carId");
        exit;
    }

    // ── All good — stash in session and show confirmation page ────────────
    $days  = calcDays($start, $end);
    $total = $days * $car['price_per_day'];

    $_SESSION['booking_draft'] = [
        'car_id'     => $carId,
        'start_date' => $start,
        'end_date'   => $end,
        'notes'      => $notes,
        'days'       => $days,
        'total'      => $total,
        'car'        => $car,          // snapshot so car data can't change between steps
    ];
}


$draft = $_SESSION['booking_draft'];
$car   = $draft['car'];

$pageTitle = 'Confirm Booking — DriveElite';
include 'includes/header.php';
?>

<!-- ── PAGE HERO ──────────────────────────────────────────────── -->
<div class="page-hero" style="padding:120px 40px 60px">
    <div class="page-hero-content">
        <div class="page-hero-tag">◈ Step 2 of 2</div>
        <h1 class="page-hero-title" style="font-size:clamp(2rem,4vw,3.5rem)">Review &amp; Confirm</h1>
        <p class="page-hero-sub">Double-check your booking details before we lock it in.</p>
    </div>
</div>

<!-- ── CONFIRMATION CARD ──────────────────────────────────────── -->
<div style="max-width:860px;margin:0 auto;padding:48px 24px 80px;display:grid;grid-template-columns:1fr 340px;gap:32px;align-items:start">

    <!-- Left: details -->
    <div>
        <!-- Car summary -->
        <div style="background:var(--bg-card);border:1px solid var(--border);border-radius:var(--radius-lg);overflow:hidden;margin-bottom:24px">
            <div style="aspect-ratio:16/7;overflow:hidden;background:var(--bg-elevated)">
                <img src="assets/images/<?= htmlspecialchars($car['image']) ?>"
                     onerror="this.src='assets/images/car-placeholder.svg'"
                     alt="<?= htmlspecialchars($car['name']) ?>"
                     style="width:100%;height:100%;object-fit:cover">
            </div>
            <div style="padding:20px 24px">
                <div style="font-size:0.75rem;color:var(--accent);letter-spacing:1.5px;text-transform:uppercase;font-weight:700;margin-bottom:4px">
                    <?= htmlspecialchars($car['brand']) ?>
                </div>
                <div style="font-size:1.4rem;font-weight:700;margin-bottom:8px">
                    <?= htmlspecialchars($car['name']) ?>
                </div>
                <div style="display:flex;gap:16px;flex-wrap:wrap">
                    <span style="font-size:0.82rem;color:var(--text-secondary)"><i class="fa fa-gas-pump" style="color:var(--accent);margin-right:5px"></i><?= ucfirst($car['fuel_type']) ?></span>
                    <span style="font-size:0.82rem;color:var(--text-secondary)"><i class="fa fa-cogs" style="color:var(--accent);margin-right:5px"></i><?= ucfirst($car['transmission']) ?></span>
                    <span style="font-size:0.82rem;color:var(--text-secondary)"><i class="fa fa-users" style="color:var(--accent);margin-right:5px"></i><?= $car['seats'] ?> Seats</span>
                    <span style="font-size:0.82rem;color:var(--text-secondary)"><i class="fa fa-tag" style="color:var(--accent);margin-right:5px"></i><?= ucfirst($car['category']) ?></span>
                </div>
            </div>
        </div>

        <!-- Booking dates -->
        <div style="background:var(--bg-card);border:1px solid var(--border);border-radius:var(--radius-lg);padding:24px;margin-bottom:24px">
            <h3 style="font-size:0.8rem;text-transform:uppercase;letter-spacing:1.5px;color:var(--accent);margin-bottom:20px">
                <i class="fa fa-calendar-alt" style="margin-right:8px"></i>Booking Dates
            </h3>
            <div style="display:grid;grid-template-columns:1fr auto 1fr;gap:16px;align-items:center">
                <div style="background:var(--bg-elevated);border:1px solid var(--border);border-radius:var(--radius);padding:16px;text-align:center">
                    <div style="font-size:0.7rem;color:var(--text-muted);text-transform:uppercase;letter-spacing:1px;margin-bottom:6px">Pick-up</div>
                    <div style="font-family:var(--font-display);font-size:1.4rem;letter-spacing:1px">
                        <?= date('d M', strtotime($draft['start_date'])) ?>
                    </div>
                    <div style="font-size:0.8rem;color:var(--text-secondary)"><?= date('Y', strtotime($draft['start_date'])) ?></div>
                </div>
                <div style="text-align:center;color:var(--accent);font-size:1.2rem">→</div>
                <div style="background:var(--bg-elevated);border:1px solid var(--border);border-radius:var(--radius);padding:16px;text-align:center">
                    <div style="font-size:0.7rem;color:var(--text-muted);text-transform:uppercase;letter-spacing:1px;margin-bottom:6px">Return</div>
                    <div style="font-family:var(--font-display);font-size:1.4rem;letter-spacing:1px">
                        <?= date('d M', strtotime($draft['end_date'])) ?>
                    </div>
                    <div style="font-size:0.8rem;color:var(--text-secondary)"><?= date('Y', strtotime($draft['end_date'])) ?></div>
                </div>
            </div>
            <div style="margin-top:16px;text-align:center;font-size:0.85rem;color:var(--text-secondary)">
                <i class="fa fa-clock" style="color:var(--accent);margin-right:6px"></i>
                Duration: <strong style="color:var(--text-primary)"><?= $draft['days'] ?> day<?= $draft['days'] > 1 ? 's' : '' ?></strong>
            </div>
        </div>

        <!-- Notes -->
        <?php if ($draft['notes']): ?>
        <div style="background:var(--bg-card);border:1px solid var(--border);border-radius:var(--radius-lg);padding:20px;margin-bottom:24px">
            <h3 style="font-size:0.8rem;text-transform:uppercase;letter-spacing:1.5px;color:var(--accent);margin-bottom:12px">
                <i class="fa fa-sticky-note" style="margin-right:8px"></i>Your Notes
            </h3>
            <p style="color:var(--text-secondary);font-size:0.9rem;line-height:1.6">
                <?= nl2br(htmlspecialchars($draft['notes'])) ?>
            </p>
        </div>
        <?php endif; ?>

        <!-- Policy note -->
        <div style="background:rgba(59,130,246,0.08);border:1px solid rgba(59,130,246,0.25);border-radius:var(--radius);padding:16px 20px">
            <p style="font-size:0.82rem;color:#93c5fd;line-height:1.6;margin:0">
                <i class="fa fa-info-circle" style="margin-right:8px"></i>
                <strong>Cancellation policy:</strong> Free cancellation up to 48 hours before pick-up. After that, a cancellation fee may apply. You can manage reservations from your profile page.
            </p>
        </div>
    </div>

    <!-- Right: price summary + confirm button -->
    <div>
        <div style="background:var(--bg-card);border:1px solid var(--border);border-radius:var(--radius-lg);padding:28px;position:sticky;top:90px">
            <h3 style="font-family:var(--font-display);font-size:1.3rem;letter-spacing:1px;margin-bottom:24px">
                Price Summary
            </h3>

            <!-- breakdown -->
            <div style="display:flex;flex-direction:column;gap:12px;margin-bottom:20px">
                <div style="display:flex;justify-content:space-between;font-size:0.875rem">
                    <span style="color:var(--text-secondary)">Daily rate</span>
                    <span><?= formatPrice($car['price_per_day']) ?></span>
                </div>
                <div style="display:flex;justify-content:space-between;font-size:0.875rem">
                    <span style="color:var(--text-secondary)">Duration</span>
                    <span><?= $draft['days'] ?> day<?= $draft['days'] > 1 ? 's' : '' ?></span>
                </div>
                <div style="display:flex;justify-content:space-between;font-size:0.875rem">
                    <span style="color:var(--text-secondary)">Insurance</span>
                    <span style="color:#4ade80">Included ✓</span>
                </div>
            </div>

            <div style="border-top:1px solid var(--border);padding-top:16px;margin-bottom:24px">
                <div style="display:flex;justify-content:space-between;align-items:baseline">
                    <span style="font-weight:700">Total</span>
                    <span style="font-family:var(--font-display);font-size:2.2rem;color:var(--accent)">
                        <?= formatPrice($draft['total']) ?>
                    </span>
                </div>
                <p style="font-size:0.75rem;color:var(--text-muted);margin-top:4px">VAT included · Payment at pickup</p>
            </div>

            <!-- FINAL CONFIRM FORM -->
            <form action="reserve.php" method="POST" id="confirmForm">
                <input type="hidden" name="confirm_booking" value="1">
                <button type="submit" class="btn-primary btn-full" style="font-size:1rem;padding:15px;justify-content:center" id="confirmBtn">
                    <i class="fa fa-check-circle"></i> Confirm Booking
                </button>
            </form>

            <div style="margin-top:12px">
                <a href="car.php?id=<?= $car['id'] ?>" class="btn-secondary btn-full"
                   style="justify-content:center;font-size:0.875rem"
                   onclick="<?php echo "fetch('clear-draft.php')"; ?>">
                    <i class="fa fa-arrow-left"></i> Go Back &amp; Change Dates
                </a>
            </div>

            <div style="margin-top:20px;padding-top:16px;border-top:1px solid var(--border)">
                <div style="display:flex;align-items:center;gap:8px;font-size:0.78rem;color:var(--text-muted);margin-bottom:8px">
                    <i class="fa fa-shield-alt" style="color:#4ade80"></i> Fully insured
                </div>
                <div style="display:flex;align-items:center;gap:8px;font-size:0.78rem;color:var(--text-muted);margin-bottom:8px">
                    <i class="fa fa-headset" style="color:var(--accent)"></i> 24/7 roadside support
                </div>
                <div style="display:flex;align-items:center;gap:8px;font-size:0.78rem;color:var(--text-muted)">
                    <i class="fa fa-undo" style="color:#60a5fa"></i> Free cancellation (48h)
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Prevent double-submit
document.getElementById('confirmForm').addEventListener('submit', function() {
    const btn = document.getElementById('confirmBtn');
    btn.disabled = true;
    btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Processing...';
});
</script>

<?php include 'includes/footer.php'; ?>