<?php

require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Login — DriveElite';

if (isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email'] ?? '');
    $pass  = $_POST['password'] ?? '';

    if (empty($email) || empty($pass)) {
        $error = 'Please fill in all fields.';
    } else {

        $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($pass, $user['password'])) {

            $_SESSION['user'] = $user;

            flash('success', 'Welcome back, ' . $user['name'] . '!');

            $redirect = $_GET['redirect'] ?? 'index.php';
            header('Location: ' . $redirect);
            exit;

        } else {
            $error = 'Invalid email or password.';
        }
    }
}

include 'includes/header.php';
?>

<div class="auth-page">
    <div class="auth-card">
        <div style="text-align:center;margin-bottom:8px">
            <span style="font-size:2rem">◈</span>
        </div>

        <h2 style="text-align:center">Welcome Back</h2>
        <p class="auth-sub" style="text-align:center">Sign in to your DriveElite account</p>

        <?php if ($error): ?>
            <div class="alert alert-danger">
                <i class="fa fa-exclamation-circle"></i>
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST" class="auth-form">

            <div class="form-group">
                <label class="form-label">Email Address</label>
                <div class="input-wrap">
                    <i class="fa fa-envelope input-icon"></i>
                    <input type="email" name="email" class="form-control"
                           placeholder="your@email.com"
                           value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                           required>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" style="display:flex;justify-content:space-between">
                    Password
                    <a href="#" style="font-size:0.8rem;color:var(--accent)">Forgot password?</a>
                </label>

                <div class="input-wrap">
                    <i class="fa fa-lock input-icon"></i>
                    <input type="password" name="password" id="passwordInput"
                           class="form-control"
                           placeholder="••••••••"
                           required>

                    <button type="button" class="input-toggle" onclick="
                        const i=document.getElementById('passwordInput');
                        i.type = (i.type === 'password') ? 'text' : 'password';
                        this.innerHTML = (i.type === 'password')
                        ? '<i class=\'fa fa-eye\'></i>'
                        : '<i class=\'fa fa-eye-slash\'></i>';
                    ">
                        <i class="fa fa-eye"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn-primary btn-full" style="margin-top:8px">
                <i class="fa fa-sign-in-alt"></i> Sign In
            </button>
        </form>

        <div class="auth-divider">or</div>

        <!-- Demo Admin Account 
        <div style="background:var(--accent-dim);border:1px solid var(--border-accent);border-radius:10px;padding:12px 16px;font-size:0.8rem;margin-bottom:16px">
            <div style="color:var(--accent);font-weight:700;margin-bottom:6px">Demo Admin Account</div>
            <div>Email: <strong>admin@carrental.com</strong></div>
            <div>Password: <strong>admin123</strong></div>
        </div> -->

        <p class="auth-footer">
            Don't have an account? <a href="register.php">Create one →</a>
        </p>
    </div>
</div>

<?php include 'includes/footer.php'; ?>