
<?php
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: contactus.php');
    exit;
}

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$message = trim($_POST['message'] ?? '');

if (
    $name === '' ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    $message === '' ||
    strlen($name) > 100 ||
    strlen($email) > 150
) {
    header('Location: contactus.php?error=1');
    exit;
}

try {
    $stmt = $pdo->prepare("
        INSERT INTO contact_messages (name, email, subject, message)
        VALUES (?, ?, ?, ?)
    ");

    $stmt->execute([
        $name,
        $email,
        'Contact Us Feedback',
        $message
    ]);

    header('Location: contactus.php?success=1');
    exit;

} catch (PDOException $e) {
    error_log($e->getMessage());
    header('Location: contactus.php?error=1');
    exit;
}
