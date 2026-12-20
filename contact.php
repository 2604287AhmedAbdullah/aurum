<?php
$pageTitle = 'Contact Us';
require_once __DIR__ . '/includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['name'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $phone   = trim($_POST['phone'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $subject === '' || $message === '') {
        setFlash('error', 'Please complete all required fields with a valid email address.');
    } else {
        $stmt = $pdo->prepare("
            INSERT INTO messages (name, email, phone, subject, message)
            VALUES (?, ?, ?, ?, ?)
        ");
        $stmt->execute([$name, $email, $phone, $subject, $message]);
        setFlash('success', 'Thank you for reaching out! Your message has been received.');
        redirect('contact.php');
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<section class="section">
    <div class="container">
        <div class="section-header">
            <h1>Contact Us</h1>
            <p>Questions about custom sizing, bespoke orders, or private showroom visits? Send us a message.</p>
        </div>

        <div class="grid-2">
            <div class="form-card">
                <h2 style="margin-bottom:1.2rem;">Send a Message</h2>
                <form method="POST" action="contact.php" data-validate="contact" novalidate>
                    <div class="form-group">
                        <label for="cName">Full Name *</label>
                        <input type="text" id="cName" name="name" data-required="true" value="<?= e($_POST['name'] ?? ($_SESSION['user']['name'] ?? '')) ?>">
                    </div>
                    <div class="form-group">
                        <label for="cEmail">Email Address *</label>
                        <input type="email" id="cEmail" name="email" data-required="true" value="<?= e($_POST['email'] ?? ($_SESSION['user']['email'] ?? '')) ?>">
                    </div>
                    <div class="form-group">
                        <label for="cPhone">Phone Number *</label>
                        <input type="text" id="cPhone" name="phone" data-required="true" placeholder="+1-555-0123" value="<?= e($_POST['phone'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label for="cSubject">Subject *</label>
                        <input type="text" id="cSubject" name="subject" data-required="true" value="<?= e($_POST['subject'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label for="cMessage">Message *</label>
                        <textarea id="cMessage" name="message" rows="5" data-required="true"><?= e($_POST['message'] ?? '') ?></textarea>
                    </div>
                    <button type="submit" class="btn btn-block">Send Message</button>
                </form>
            </div>

            <div class="form-card">
                <h2 style="margin-bottom:1rem;">Visit Our Boutique</h2>
                <p><strong>Address:</strong> 100 Gold Avenue, Suite 1, Downtown Jewelers District</p>
                <p style="margin-top:0.5rem;"><strong>Phone:</strong> +1 (555) 010-2026</p>
                <p style="margin-top:0.5rem;"><strong>Email:</strong> concierge@aurum.com</p>

                <h3 style="margin-top:1.4rem; margin-bottom:0.4rem;">Opening Hours</h3>
                <p>Monday – Friday: 10:00 AM – 7:00 PM</p>
                <p>Saturday: 11:00 AM – 6:00 PM</p>
                <p>Sunday: Closed</p>

                <iframe
                    class="map-frame"
                    title="Boutique Location Map"
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                    src="https://maps.google.com/maps?q=Fifth%20Avenue%20New%20York&t=&z=14&ie=UTF8&iwloc=&output=embed">
                </iframe>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
