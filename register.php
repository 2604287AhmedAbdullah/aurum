<?php
$pageTitle = 'Register';
require_once __DIR__ . '/includes/db.php';

if (isLoggedIn()) {
    redirect('shop.php');
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="container auth-wrap">
    <div class="form-card">
        <h1 style="margin-bottom:0.4rem;">Create Account</h1>
        <p style="color:#6c655c; margin-bottom:1.4rem;">Register to shop and place orders.</p>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
