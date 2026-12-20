<?php
require_once __DIR__ . '/includes/db.php';

if (isLoggedIn()) {
    redirect('shop.php');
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
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
