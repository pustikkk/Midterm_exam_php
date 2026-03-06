<?php
include 'connect.php';

// Ensure an ID is provided in the URL
if (!isset($_GET['id'])) {
    die("No member ID provided.");
}
// Store the user ID
$userId = $_GET['id'];
// Handle form submission for updating user
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Retrieve and sanitize form inputs
    $first_name = trim($_POST['first_name'] ?? '');
    $last_name = trim($_POST['last_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');

    // Basic validation
    if ($first_name === '' || $last_name === '' || $phone === '' || $email === '') {
        $error = "Full info is required!";
    } else {
        $sql = "
            UPDATE registrations
            SET first_name = :first_name,
                last_name = :last_name,
                email = :email,
                phone = :phone,
            WHERE id = :userId
        ";
        // Update user record using prepared statement
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':first_name', $last_name);
        $stmt->bindParam(':last_name', $last_name);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':phone', $phone);
        $stmt->execute();
        // Redirect back
        header('Location: admin.php');
        exit;
    }
}

// Load existing user data for form pre-fill
$stmt = $pdo->prepare("SELECT * FROM registrations WHERE id = :id");
$stmt->execute([':id' => $userId]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Stop if member does not exist
if (!$user) {
    die("Member not found.");
}
?>



    <h2>Edit User</h2>
    <!-- Display validation error -->
<?php if (!empty($error)): ?>
    <div><?= htmlspecialchars($error) ?></div>
<?php endif; ?>
    <!-- Edit user form -->
    <form method="post">
        <input type="text" name="first_name"  placeholder="First Name" value="<?= htmlspecialchars($user['first_name']) ?>" required>
        <input type="text" name="last_name"  placeholder="Last Name" value="<?= htmlspecialchars($user['last_name']) ?>" required>
        <input type="email" name="email" placeholder="Email" value="<?= htmlspecialchars($user['email']) ?>" required>
        <input type="text" name="phone"  placeholder="Phone" value="<?= htmlspecialchars($user['phone']) ?>" required>

        <button>Save Changes</button>
        <a href="admin.php">Cancel</a>
    </form>
