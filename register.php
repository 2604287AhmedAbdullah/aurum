<?php
$pageTitle = 'Register';
require_once __DIR__ . '/includes/db.php';

if (isLoggedIn()) {
    redirect('shop.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name'] ?? '');
    $email    = strtolower(trim($_POST['email'] ?? ''));
    $phone    = trim($_POST['phone'] ?? '');
    $address  = trim($_POST['address'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
        setFlash('error', 'Provide a valid name, email, and a password of at least 6 characters.');
    } elseif ($password !== $confirm) {
        setFlash('error', 'Passwords do not match.');
    } else {
        $check = $pdo->prepare("SELECT userID FROM users WHERE email = ?");
        $check->execute([$email]);
        if ($check->fetch()) {
            setFlash('error', 'An account with this email already exists.');
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("
                INSERT INTO users (name, email, password, phone, address, role)
                VALUES (?, ?, ?, ?, ?, 'customer')
            ");
            $stmt->execute([$name, $email, $hash, $phone, $address]);
            setFlash('success', 'Registration successful! You can now log in.');
            redirect('login.php');
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="container auth-wrap">
    <div class="form-card">
        <h1 style="margin-bottom:0.4rem;">Create Account</h1>
        <p style="color:#6c655c; margin-bottom:1.4rem;">Register to shop and place orders.</p>

        <form method="POST" action="register.php" data-validate="register" novalidate>
            <div class="form-group">
                <label for="rName">Full Name *</label>
                <input type="text" id="rName" name="name" data-required="true" value="<?= e($_POST['name'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label for="rEmail">Email *</label>
                <input type="email" id="rEmail" name="email" data-required="true" value="<?= e($_POST['email'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label for="rPhone">Phone *</label>
                <input type="text" id="rPhone" name="phone" data-required="true" value="<?= e($_POST['phone'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label for="rAddress">Shipping Address *</label>
                <textarea id="rAddress" name="address" rows="2" data-required="true"><?= e($_POST['address'] ?? '') ?></textarea>
            </div>
            <div class="form-group">
                <label for="rPassword">Password (min 6 chars) *</label>
                <input type="password" id="rPassword" name="password" data-required="true">
            </div>
            <div class="form-group">
                <label for="rConfirm">Confirm Password *</label>
                <input type="password" id="rConfirm" name="confirm_password" data-required="true">
            </div>
            <button type="submit" class="btn btn-block">Register</button>
        </form>

        <p style="margin-top:1rem; text-align:center; font-size:0.9rem;">
            Already have an account? <a href="login.php" style="color:#b08434; font-weight:600;">Log in</a>
        </p>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
