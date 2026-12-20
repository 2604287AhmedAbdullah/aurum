<?php
require_once __DIR__ . '/includes/db.php';

if (isLoggedIn()) {
    redirect('shop.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        setFlash('error', 'Please enter both your email and password.');
        redirect('login.php');
    }

    // Only allow customer accounts to sign in through the public login page
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND role = 'customer' LIMIT 1");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user'] = [
            'userID' => $user['userID'],
            'name'   => $user['name'],
            'email'  => $user['email'],
            'role'   => $user['role'],
        ];
        setFlash('success', 'Welcome back, ' . $user['name'] . '.');
        redirect('shop.php');
    } else {
        setFlash('error', 'Invalid email or password.');
        redirect('login.php');
    }
}

$pageTitle = 'Login';
require_once __DIR__ . '/includes/header.php';
?>

<section class="section">
    <div class="container auth-wrap">
        <div class="form-card">
            <div class="section-header" style="margin-bottom: 1.5rem;">
                <h1 style="font-size: 2rem;">Sign In</h1>
                <p>Access your Aurum Fine Jewelry account.</p>
            </div>

            <form method="POST" action="login.php" data-validate="login">
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" required autocomplete="email">
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required autocomplete="current-password">
                </div>

                <button type="submit" class="btn btn-block">Login</button>
            </form>

            <p style="text-align: center; margin-top: 1.25rem; font-size: 0.8rem; color: var(--muted);">
                New to Aurum? <a href="register.php" style="color: var(--tiffany-dark); text-decoration: underline;">Create an account</a>
            </p>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
