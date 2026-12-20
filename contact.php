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

<?php require_once __DIR__ . '/includes/footer.php'; ?>
