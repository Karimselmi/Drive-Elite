<?php

require_once 'config/db.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Register — DriveElite';

if (isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name  = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $pass  = $_POST['password'] ?? '';
    $pass2 = $_POST['password2'] ?? '';

    if (!$name) {
        $errors[] = 'Name is required.';
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Valid email required.';
    }

    if (strlen($pass) < 6) {
        $errors[] = 'Password must be at least 6 characters.';
    }

    if ($pass !== $pass2) {
        $errors[] = 'Passwords do not match.';
    }

   
    if (empty($errors)) {

        $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $check->execute([$email]);
        $existing = $check->fetch();

        if ($existing) {
            $errors[] = 'Email already registered.';
        }
    }

   
    if (empty($errors)) {

        $hashed = password_hash($pass, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("
            INSERT INTO users (name, email, phone, password)
            VALUES (?, ?, ?, ?)
        ");

        $stmt->execute([
            $name,
            $email,
            $phone,
            $hashed
        ]);

        $userId = $conn->lastInsertId();

        $stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$userId]);
        $user = $stmt->fetch();

        $_SESSION['user'] = $user;

        flash('success', 'Account created! Welcome to DriveElite, ' . $name . '!');

        header('Location: index.php');
        exit;
    }
}
?>

<?php include 'includes/header.php'; ?>

<div class="auth-page">
    <div class="auth-card">

        <div style="text-align:center;margin-bottom:8px">
            <span style="font-size:2rem">◈</span>
        </div>

        <h2 style="text-align:center">Create Account</h2>
        <p class="auth-sub" style="text-align:center">
            Join thousands of satisfied DriveElite customers
        </p>

        <?php foreach ($errors as $e): ?>
            <div class="alert alert-danger">
                <i class="fa fa-exclamation-circle"></i>
                <?= htmlspecialchars($e) ?>
            </div>
        <?php endforeach; ?>

        <form method="POST" class="auth-form">

            <div class="form-group">
                <label class="form-label">Full Name</label>
                <input type="text" name="name" class="form-control"
                       value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required>
            </div>

            <div class="form-group">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-control"
                       value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
            </div>

            <div class="form-group">
                <label class="form-label">Phone Number</label>
                <input type="tel" name="phone" class="form-control"
                       value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
            </div>

            <div class="form-group">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>

            <div class="form-group">
                <label class="form-label">Confirm Password</label>
                <input type="password" name="password2" class="form-control" required>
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