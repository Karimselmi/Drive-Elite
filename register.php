<?php
require_once 'config/db.php';
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Register — DriveElite';

if (isLoggedIn()) { header('Location: index.php'); exit; }

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = sanitize($conn, $_POST['name']);
    $email = sanitize($conn, $_POST['email']);
    $phone = sanitize($conn, $_POST['phone']);
    $pass  = $_POST['password'];
    $pass2 = $_POST['password2'];

    if (!$name)  $errors[] = 'Name is required.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email required.';
    if (strlen($pass) < 6) $errors[] = 'Password must be at least 6 characters.';
    if ($pass !== $pass2) $errors[] = 'Passwords do not match.';

    // Check duplicate email
    if (empty($errors)) {
        $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $check->bind_param('s', $email);
        $check->execute();
        if ($check->get_result()->num_rows > 0) $errors[] = 'Email already registered.';
    }

    if (empty($errors)) {
        $hashed = password_hash($pass, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (name, email, phone, password) VALUES (?, ?, ?, ?)");
        $stmt->bind_param('ssss', $name, $email, $phone, $hashed);

        if ($stmt->execute()) {
            $userId = $conn->insert_id;
            $user = $conn->query("SELECT * FROM users WHERE id=$userId")->fetch_assoc();
            $_SESSION['user'] = $user;
            flash('success', 'Account created! Welcome to DriveElite, ' . $name . '!');
            header('Location: index.php');
            exit;
        } else {
            $errors[] = 'Registration failed. Please try again.';
        }
    }
}
?>
<?php include 'includes/header.php'; ?>

<div class="auth-page">
    <div class="auth-card">
        <div style="text-align:center;margin-bottom:8px"><span style="font-size:2rem">◈</span></div>
        <h2 style="text-align:center">Create Account</h2>
        <p class="auth-sub" style="text-align:center">Join thousands of satisfied DriveElite customers</p>

        <?php foreach ($errors as $e): ?>
        <div class="alert alert-danger"><i class="fa fa-exclamation-circle"></i> <?= htmlspecialchars($e) ?></div>
        <?php endforeach; ?>

        <form method="POST" class="auth-form">
            <div class="form-group">
                <label class="form-label">Full Name</label>
                <div class="input-wrap">
                    <i class="fa fa-user input-icon"></i>
                    <input type="text" name="name" class="form-control"
                           placeholder="John Doe"
                           value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Email Address</label>
                <div class="input-wrap">
                    <i class="fa fa-envelope input-icon"></i>
                    <input type="email" name="email" class="form-control"
                           placeholder="your@email.com"
                           value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Phone Number</label>
                <div class="input-wrap">
                    <i class="fa fa-phone input-icon"></i>
                    <input type="tel" name="phone" class="form-control"
                           placeholder="+216 XX XXX XXX"
                           value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Password</label>
                <div class="input-wrap">
                    <i class="fa fa-lock input-icon"></i>
                    <input type="password" name="password" id="pw1" class="form-control"
                           placeholder="Min 6 characters" required>
                    <button type="button" class="input-toggle" onclick="
                        const i=document.getElementById('pw1');
                        i.type=i.type==='password'?'text':'password'
                    "><i class="fa fa-eye"></i></button>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Confirm Password</label>
                <div class="input-wrap">
                    <i class="fa fa-lock input-icon"></i>
                    <input type="password" name="password2" class="form-control"
                           placeholder="Repeat password" required>
                </div>
            </div>

            <div style="font-size:0.8rem;color:var(--text-secondary);margin:8px 0 16px">
                By creating an account you agree to our <a href="#" style="color:var(--accent)">Terms of Service</a>.
            </div>

            <button type="submit" class="btn-primary btn-full">
                <i class="fa fa-user-plus"></i> Create Account
            </button>
        </form>

        <p class="auth-footer">
            Already have an account? <a href="login.php">Sign in →</a>
        </p>
    </div>
</div>

<?php include 'includes/footer.php'; ?>