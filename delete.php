<?php
include 'connect.php';

// Ensure we have a user ID in the URL
if (!isset($_GET['id'])) {
    die("No user ID provided.");
}

$userId = $_GET['id'];

// Delete the user record
$stmt = $pdo->prepare("DELETE FROM registrations WHERE id = :id");
$stmt->execute([':id' => $userId]);

// Reload the page
header('Location: admin.php');
exit;
?>