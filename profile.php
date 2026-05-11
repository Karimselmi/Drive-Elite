<?php
require_once 'config/db.php';
require_once __DIR__ . '/includes/functions.php';
requireLogin();
$pageTitle = 'My Profile — DriveElite';

$userId = (int)$_SESSION['user']['id'];


// ── Update profile info ───────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $name  = trim($_POST['name']    ?? '');
    $phone = trim($_POST['phone']   ?? '');
    $addr  = trim($_POST['address'] ?? '');

    if (!$name) {
        flash('error', 'Name cannot be empty.');
    } else {
        $name  = $conn->real_escape_string(htmlspecialchars($name));
        $phone = $conn->real_escape_string(htmlspecialchars($phone));
        $addr  = $conn->real_escape_string(htmlspecialchars($addr));

        $stmt = $conn->prepare("UPDATE users SET name=?, phone=?, address=? WHERE id=?");
        $stmt->bind_param('sssi', $name, $phone, $addr, $userId);
        if ($stmt->execute()) {
            $_SESSION['user']['name']    = $name;
            $_SESSION['user']['phone']   = $phone;
            $_SESSION['user']['address'] = $addr;
            flash('success', 'Profile updated successfully.');
        } else {
            flash('error', 'Update failed. Please try again.');
        }
    }
    header('Location: profile.php?tab=settings');
    exit;
}

// ── Change password ───────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_password'])) {
    $curr = $_POST['current_password'] ?? '';
    $new  = $_POST['new_password']     ?? '';
    $conf = $_POST['confirm_password'] ?? '';

    // Fetch fresh hash
    $row = $conn->query("SELECT password FROM users WHERE id=$userId")->fetch_assoc();

    if (!password_verify($curr, $row['password'])) {
        flash('error', 'Current password is incorrect.');
    } elseif (strlen($new) < 6) {
        flash('error', 'New password must be at least 6 characters.');
    } elseif ($new !== $conf) {
        flash('error', 'New passwords do not match.');
    } else {
        $hash = password_hash($new, PASSWORD_DEFAULT);
        $esc  = $conn->real_escape_string($hash);
        $conn->query("UPDATE users SET password='$esc' WHERE id=$userId");
        flash('success', 'Password changed successfully.');
    }
    header('Location: profile.php?tab=security');
    exit;
}

// ── Cancel a reservation ──────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['cancel'])) {
    $resId = (int)$_GET['cancel'];
    // Only allow cancelling own pending/confirmed future reservations
    $res = $conn->query("
        SELECT * FROM reservations
        WHERE id=$resId AND user_id=$userId
          AND status IN ('pending','confirmed')
          AND start_date > CURDATE()
    ");
    if ($res->num_rows > 0) {
        $conn->query("UPDATE reservations SET status='cancelled' WHERE id=$resId");
        flash('success', 'Reservation #' . $resId . ' has been cancelled.');
    } else {
        flash('error', 'Cannot cancel this reservation.');
    }
    header('Location: profile.php?tab=reservations');
    exit;
}


$user = $conn->query("SELECT * FROM users WHERE id=$userId")->fetch_assoc();

$reservations = $conn->query("
    SELECT r.*, c.name AS car_name, c.brand, c.image, c.price_per_day
    FROM   reservations r
    JOIN   cars c ON c.id = r.car_id
    WHERE  r.user_id = $userId
    ORDER  BY r.created_at DESC
");
$resRows = $reservations->fetch_all(MYSQLI_ASSOC);

$totalSpent = (float)($conn->query("
    SELECT COALESCE(SUM(total_price),0) AS s
    FROM reservations
    WHERE user_id=$userId AND status NOT IN ('cancelled')
")->fetch_assoc()['s'] ?? 0);

$totalTrips = (int)($conn->query("
    SELECT COUNT(*) AS c FROM reservations
    WHERE user_id=$userId AND status='completed'
")->fetch_assoc()['c']);

$pendingCount = (int)($conn->query("
    SELECT COUNT(*) AS c FROM reservations
    WHERE user_id=$userId AND status='pending'
")->fetch_assoc()['c']);

$activeTab = in_array($_GET['tab'] ?? '', ['reservations','settings','security'])
           ? $_GET['tab']
           : 'reservations';
?>
<?php include 'includes/header.php'; ?>

<div class="profile-layout">

    <!-- ════════════ SIDEBAR ════════════ -->
    <aside class="profile-sidebar">
        <!-- Avatar -->
        <div class="profile-avatar" style="font-size:2rem;background:var(--accent-dim);border:2px solid var(--border-accent)">
            <?= strtoupper(substr($user['name'], 0, 1)) ?>
        </div>
        <div class="profile-name"><?= htmlspecialchars($user['name']) ?></div>
        <div class="profile-email"><?= htmlspecialchars($user['email']) ?></div>
        <?php if ($user['role'] === 'admin'): ?>
        <div style="margin:6px auto 0;background:var(--accent-dim);border:1px solid var(--border-accent);border-radius:50px;padding:3px 12px;font-size:0.7rem;font-weight:700;color:var(--accent);text-transform:uppercase;letter-spacing:1px;width:fit-content">Admin</div>
        <?php endif; ?>

        <hr class="divider">

        <!-- Tab nav -->
        <nav class="profile-nav">
            <button class="profile-nav-link" data-tab="reservations">
                <i class="fa fa-calendar" style="width:16px"></i>
                My Reservations
                <?php if ($pendingCount > 0): ?>
                <span style="margin-left:auto;background:var(--accent);color:#000;border-radius:50px;font-size:0.65rem;font-weight:800;padding:2px 7px"><?= $pendingCount ?></span>
                <?php endif; ?>
            </button>
            <button class="profile-nav-link" data-tab="settings">
                <i class="fa fa-cog" style="width:16px"></i> Account Settings
            </button>
            <button class="profile-nav-link" data-tab="security">
                <i class="fa fa-shield-alt" style="width:16px"></i> Security
            </button>
        </nav>

        <hr class="divider">

        <!-- Stats -->
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px">
            <div style="text-align:center;background:var(--bg-elevated);border-radius:10px;padding:14px 8px">
                <div style="font-family:var(--font-display);font-size:1.5rem;color:var(--accent)"><?= $totalTrips ?></div>
                <div style="font-size:0.7rem;color:var(--text-secondary);margin-top:2px">Completed</div>
            </div>
            <div style="text-align:center;background:var(--bg-elevated);border-radius:10px;padding:14px 8px">
                <div style="font-family:var(--font-display);font-size:1.1rem;color:var(--accent)"><?= number_format($totalSpent, 0) ?></div>
                <div style="font-size:0.7rem;color:var(--text-secondary);margin-top:2px">DT Spent</div>
            </div>
        </div>

        <?php if ($user['role'] === 'admin'): ?>
        <a href="/admin/dashboard.php" style="display:flex;align-items:center;gap:10px;margin-top:16px;padding:10px 14px;color:var(--accent);text-decoration:none;font-size:0.875rem;font-weight:600;border-radius:8px;border:1px solid var(--border-accent);background:var(--accent-dim);transition:all 0.2s">
            <i class="fa fa-tachometer-alt"></i> Admin Panel
        </a>
        <?php endif; ?>

        <a href="logout.php"
           style="display:flex;align-items:center;gap:10px;margin-top:12px;padding:10px 14px;color:var(--text-secondary);text-decoration:none;font-size:0.875rem;border-radius:8px;transition:all 0.2s"
           onmouseover="this.style.background='rgba(239,68,68,0.1)';this.style.color='#f87171'"
           onmouseout="this.style.background='';this.style.color=''">
            <i class="fa fa-sign-out-alt"></i> Logout
        </a>
    </aside>

    <!-- ════════════ MAIN AREA ════════════ -->
    <div class="profile-main">

        <!-- ── RESERVATIONS TAB ────────────────────────── -->
        <div class="profile-section" data-tab="reservations">
            <h2 class="profile-section-title">My Reservations</h2>

            <?php if (empty($resRows)): ?>
            <div style="text-align:center;padding:80px 40px;background:var(--bg-card);border:1px solid var(--border);border-radius:var(--radius-lg)">
                <i class="fa fa-calendar-times" style="font-size:3rem;color:var(--text-muted);margin-bottom:20px;display:block"></i>
                <h3 style="margin-bottom:8px">No reservations yet</h3>
                <p style="color:var(--text-secondary);margin-bottom:24px">Browse our fleet and book your first car!</p>
                <a href="cars.php" class="btn-primary"><i class="fa fa-car"></i> Browse Cars</a>
            </div>

            <?php else:
                // Group by status for summary bar
                $statusCounts = array_count_values(array_column($resRows, 'status'));
            ?>

            <!-- Summary pills -->
            <div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:20px">
                <?php
                $pills = [
                    'pending'   => ['#facc15','rgba(234,179,8,0.15)'],
                    'confirmed' => ['#4ade80','rgba(34,197,94,0.15)'],
                    'completed' => ['#a5b4fc','rgba(99,102,241,0.15)'],
                    'cancelled' => ['#f87171','rgba(239,68,68,0.15)'],
                ];
                foreach ($pills as $s => [$color,$bg]):
                    if (!empty($statusCounts[$s])):
                ?>
                <span style="background:<?= $bg ?>;color:<?= $color ?>;border-radius:50px;padding:4px 14px;font-size:0.75rem;font-weight:700;text-transform:uppercase;letter-spacing:0.5px">
                    <?= ucfirst($s) ?>: <?= $statusCounts[$s] ?>
                </span>
                <?php endif; endforeach; ?>
            </div>

            <!-- Table -->
            <div style="background:var(--bg-card);border:1px solid var(--border);border-radius:var(--radius-lg);overflow:auto">
                <table class="reservations-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Car</th>
                            <th>Pick-up</th>
                            <th>Return</th>
                            <th style="text-align:center">Days</th>
                            <th style="text-align:right">Total</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($resRows as $r):
                        $days = calcDays($r['start_date'], $r['end_date']);
                        $canCancel = in_array($r['status'], ['pending','confirmed'])
                                  && $r['start_date'] > date('Y-m-d');
                    ?>
                    <tr>
                        <td>
                            <span style="font-family:var(--font-mono);font-size:0.78rem;color:var(--text-muted)">#<?= $r['id'] ?></span>
                        </td>
                        <td>
                            <div style="display:flex;align-items:center;gap:10px">
                                <img src="assets/images/<?= htmlspecialchars($r['image']) ?>"
                                     onerror="this.src='assets/images/car-placeholder.svg'"
                                     style="width:48px;height:32px;object-fit:cover;border-radius:6px;flex-shrink:0">
                                <div>
                                    <div style="font-weight:700;font-size:0.9rem"><?= htmlspecialchars($r['car_name']) ?></div>
                                    <div style="font-size:0.75rem;color:var(--text-secondary)"><?= htmlspecialchars($r['brand']) ?></div>
                                </div>
                            </div>
                        </td>
                        <td style="font-size:0.85rem;white-space:nowrap"><?= date('d M Y', strtotime($r['start_date'])) ?></td>
                        <td style="font-size:0.85rem;white-space:nowrap"><?= date('d M Y', strtotime($r['end_date'])) ?></td>
                        <td style="text-align:center;font-size:0.85rem"><?= $days ?></td>
                        <td style="text-align:right;font-family:var(--font-display);font-size:1.1rem;color:var(--accent);white-space:nowrap">
                            <?= formatPrice($r['total_price']) ?>
                        </td>
                        <td><span class="status-badge status-<?= $r['status'] ?>"><?= ucfirst($r['status']) ?></span></td>
                        <td>
                            <?php if ($canCancel): ?>
                            <a href="profile.php?cancel=<?= $r['id'] ?>&tab=reservations"
                               class="btn-delete"
                               style="font-size:0.78rem;white-space:nowrap"
                               onclick="return confirm('Cancel reservation #<?= $r['id'] ?>? This cannot be undone.')">
                                <i class="fa fa-times"></i> Cancel
                            </a>
                            <?php elseif ($r['status'] === 'completed'): ?>
                            <a href="car.php?id=<?= $r['car_id'] ?>"
                               style="font-size:0.78rem;color:var(--accent);text-decoration:none;white-space:nowrap">
                                <i class="fa fa-redo"></i> Book Again
                            </a>
                            <?php else: ?>
                            <span style="color:var(--text-muted);font-size:0.78rem">—</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>

        <!-- ── SETTINGS TAB ────────────────────────────── -->
        <div class="profile-section" data-tab="settings">
            <h2 class="profile-section-title">Account Settings</h2>

            <div style="background:var(--bg-card);border:1px solid var(--border);border-radius:var(--radius-lg);padding:32px;max-width:580px">
                <form method="POST" novalidate>
                    <input type="hidden" name="update_profile" value="1">

                    <div class="form-group">
                        <label class="form-label">Full Name <span style="color:#f87171">*</span></label>
                        <div class="input-wrap">
                            <i class="fa fa-user input-icon"></i>
                            <input type="text" name="name" class="form-control" required
                                   value="<?= htmlspecialchars($user['name']) ?>"
                                   placeholder="Your full name">
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Email Address <span style="color:var(--text-muted)">(read-only)</span></label>
                        <div class="input-wrap">
                            <i class="fa fa-envelope input-icon"></i>
                            <input type="email" class="form-control"
                                   value="<?= htmlspecialchars($user['email']) ?>"
                                   disabled
                                   style="opacity:0.5;cursor:not-allowed">
                        </div>
                        <p style="font-size:0.75rem;color:var(--text-muted);margin-top:6px">
                            Contact support to change your email address.
                        </p>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Phone Number</label>
                        <div class="input-wrap">
                            <i class="fa fa-phone input-icon"></i>
                            <input type="tel" name="phone" class="form-control"
                                   value="<?= htmlspecialchars($user['phone'] ?? '') ?>"
                                   placeholder="+216 XX XXX XXX">
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Address</label>
                        <div class="input-wrap" style="position:relative">
                            <i class="fa fa-map-marker-alt input-icon" style="top:16px;transform:none"></i>
                            <textarea name="address" class="form-control" rows="3"
                                      style="padding-left:40px"
                                      placeholder="Your address (optional)"><?= htmlspecialchars($user['address'] ?? '') ?></textarea>
                        </div>
                    </div>

                    <div style="display:flex;gap:12px;margin-top:8px">
                        <button type="submit" class="btn-primary">
                            <i class="fa fa-save"></i> Save Changes
                        </button>
                        <button type="reset" class="btn-secondary">
                            <i class="fa fa-undo"></i> Reset
                        </button>
                    </div>
                </form>
            </div>

            <!-- Account info card -->
            <div style="background:var(--bg-card);border:1px solid var(--border);border-radius:var(--radius-lg);padding:24px;max-width:580px;margin-top:20px">
                <h4 style="font-size:0.85rem;text-transform:uppercase;letter-spacing:1px;color:var(--text-secondary);margin-bottom:16px">Account Info</h4>
                <div style="display:flex;flex-direction:column;gap:10px">
                    <div style="display:flex;justify-content:space-between;font-size:0.875rem">
                        <span style="color:var(--text-secondary)">Member since</span>
                        <span><?= date('d M Y', strtotime($user['created_at'])) ?></span>
                    </div>
                    <div style="display:flex;justify-content:space-between;font-size:0.875rem">
                        <span style="color:var(--text-secondary)">Account type</span>
                        <span style="color:var(--accent);font-weight:700;text-transform:capitalize"><?= $user['role'] ?></span>
                    </div>
                    <div style="display:flex;justify-content:space-between;font-size:0.875rem">
                        <span style="color:var(--text-secondary)">Total reservations</span>
                        <span><?= count($resRows) ?></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- ── SECURITY TAB ────────────────────────────── -->
        <div class="profile-section" data-tab="security">
            <h2 class="profile-section-title">Security</h2>

            <!-- Change password -->
            <div style="background:var(--bg-card);border:1px solid var(--border);border-radius:var(--radius-lg);padding:32px;max-width:480px;margin-bottom:24px">
                <h3 style="font-size:1rem;font-weight:700;margin-bottom:20px;display:flex;align-items:center;gap:10px">
                    <span style="width:32px;height:32px;background:var(--accent-dim);border-radius:8px;display:flex;align-items:center;justify-content:center;color:var(--accent)"><i class="fa fa-key"></i></span>
                    Change Password
                </h3>
                <form method="POST" novalidate id="pwForm">
                    <input type="hidden" name="change_password" value="1">

                    <div class="form-group">
                        <label class="form-label">Current Password</label>
                        <div class="input-wrap">
                            <i class="fa fa-lock input-icon"></i>
                            <input type="password" name="current_password" id="pw_curr"
                                   class="form-control" required placeholder="Your current password">
                            <button type="button" class="input-toggle"
                                    onclick="togglePw('pw_curr',this)"><i class="fa fa-eye"></i></button>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">New Password</label>
                        <div class="input-wrap">
                            <i class="fa fa-lock input-icon"></i>
                            <input type="password" name="new_password" id="pw_new"
                                   class="form-control" required placeholder="Min. 6 characters"
                                   oninput="checkStrength(this.value)">
                            <button type="button" class="input-toggle"
                                    onclick="togglePw('pw_new',this)"><i class="fa fa-eye"></i></button>
                        </div>
                        <!-- Password strength bar -->
                        <div style="margin-top:8px;height:4px;background:var(--border);border-radius:2px;overflow:hidden">
                            <div id="strengthBar" style="height:100%;width:0;transition:all 0.3s;border-radius:2px"></div>
                        </div>
                        <p id="strengthLabel" style="font-size:0.72rem;color:var(--text-muted);margin-top:4px"></p>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Confirm New Password</label>
                        <div class="input-wrap">
                            <i class="fa fa-lock input-icon"></i>
                            <input type="password" name="confirm_password" id="pw_conf"
                                   class="form-control" required placeholder="Repeat new password">
                            <button type="button" class="input-toggle"
                                    onclick="togglePw('pw_conf',this)"><i class="fa fa-eye"></i></button>
                        </div>
                        <p id="matchLabel" style="font-size:0.72rem;margin-top:4px;display:none"></p>
                    </div>

                    <button type="submit" class="btn-primary">
                        <i class="fa fa-check"></i> Update Password
                    </button>
                </form>
            </div>

            <!-- Session / tips -->
            <div style="background:var(--bg-card);border:1px solid var(--border);border-radius:var(--radius-lg);padding:24px;max-width:480px">
                <h3 style="font-size:1rem;font-weight:700;margin-bottom:16px;display:flex;align-items:center;gap:10px">
                    <span style="width:32px;height:32px;background:rgba(59,130,246,0.15);border-radius:8px;display:flex;align-items:center;justify-content:center;color:#60a5fa"><i class="fa fa-info-circle"></i></span>
                    Security Tips
                </h3>
                <ul style="list-style:none;padding:0;display:flex;flex-direction:column;gap:10px">
                    <?php foreach ([
                        'Use a strong password with letters, numbers and symbols.',
                        'Never share your password with anyone.',
                        'Log out of shared or public computers.',
                        'Contact us immediately if you suspect unauthorized access.',
                    ] as $tip): ?>
                    <li style="display:flex;gap:10px;font-size:0.85rem;color:var(--text-secondary);line-height:1.5">
                        <i class="fa fa-check-circle" style="color:var(--accent);margin-top:2px;flex-shrink:0"></i>
                        <?= $tip ?>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>

    </div><!-- /.profile-main -->
</div><!-- /.profile-layout -->

<?php
$activeTabJson = json_encode($activeTab);
$extraJs = <<<JS
<script>
// ── Tab switching ──────────────────────────────────────────
const ACTIVE_TAB = $activeTabJson;

function switchTab(tab) {
    document.querySelectorAll('.profile-nav-link').forEach(l => {
        l.classList.toggle('active', l.dataset.tab === tab);
    });
    document.querySelectorAll('.profile-section').forEach(s => {
        s.classList.toggle('active', s.dataset.tab === tab);
    });
    // Update URL without reload
    const url = new URL(window.location);
    url.searchParams.set('tab', tab);
    history.replaceState({}, '', url);
}

document.querySelectorAll('.profile-nav-link[data-tab]').forEach(btn => {
    btn.addEventListener('click', () => switchTab(btn.dataset.tab));
});

// Activate initial tab from PHP
switchTab(ACTIVE_TAB);

// ── Password utilities ────────────────────────────────────
function togglePw(id, btn) {
    const input = document.getElementById(id);
    const isText = input.type === 'text';
    input.type = isText ? 'password' : 'text';
    btn.innerHTML = isText ? '<i class="fa fa-eye"></i>' : '<i class="fa fa-eye-slash"></i>';
}

function checkStrength(val) {
    const bar   = document.getElementById('strengthBar');
    const label = document.getElementById('strengthLabel');
    if (!val) { bar.style.width='0'; label.textContent=''; return; }

    let score = 0;
    if (val.length >= 6)  score++;
    if (val.length >= 10) score++;
    if (/[A-Z]/.test(val)) score++;
    if (/[0-9]/.test(val)) score++;
    if (/[^A-Za-z0-9]/.test(val)) score++;

    const levels = [
        { pct:'20%', color:'#ef4444', text:'Very weak' },
        { pct:'40%', color:'#f97316', text:'Weak' },
        { pct:'60%', color:'#eab308', text:'Fair' },
        { pct:'80%', color:'#22c55e', text:'Strong' },
        { pct:'100%',color:'#15803d', text:'Very strong' },
    ];
    const lvl = levels[Math.min(score, 4)];
    bar.style.width       = lvl.pct;
    bar.style.background  = lvl.color;
    label.textContent     = lvl.text;
    label.style.color     = lvl.color;
}

// Live match check
const newPw  = document.getElementById('pw_new');
const confPw = document.getElementById('pw_conf');
const matchL = document.getElementById('matchLabel');
if (confPw) {
    confPw.addEventListener('input', () => {
        if (!confPw.value) { matchL.style.display='none'; return; }
        matchL.style.display = 'block';
        if (confPw.value === newPw.value) {
            matchL.textContent  = '✓ Passwords match';
            matchL.style.color  = '#4ade80';
        } else {
            matchL.textContent  = '✗ Passwords do not match';
            matchL.style.color  = '#f87171';
        }
    });
}

// Prevent submit if passwords don't match
document.getElementById('pwForm')?.addEventListener('submit', function(e) {
    if (confPw.value && newPw.value !== confPw.value) {
        e.preventDefault();
        matchL.style.display = 'block';
        matchL.textContent   = '✗ Passwords do not match';
        matchL.style.color   = '#f87171';
        confPw.focus();
    }
});
</script>
JS;
?>
<?php include 'includes/footer.php'; ?>
