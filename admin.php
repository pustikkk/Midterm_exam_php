<?php
include 'connect.php';

// Fetch all users
$stmt = $pdo->query("SELECT * FROM registrations ORDER BY id DESC");
$registrations = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!-- Main Page Content -->
<h2>Registered users</h2>


<table>
    <tr>
        <th>Name</th>
        <th>Email</th>
        <th>Phone</th>

    </tr>
    <?php if (count($registrations) > 0): ?>
        <!-- Loop through each team member -->
        <?php foreach ($registrations as $registration): ?>
            <tr>
                <td><?= htmlspecialchars($registration['first_name'] . ' ' . $registration['last_name']) ?></td>
                <td><?= htmlspecialchars($registration['email']) ?></td>
                <td><?= htmlspecialchars($registration['phone']) ?></td>
                <td>
                    <!-- Edit and delete actions -->
                    <a href="update.php?id=<?= $registration['id'] ?>" class="btn btn-sm btn-primary">Edit</a>
                    <a href="delete.php?id=<?= $registration['id'] ?>"  onclick="return confirm('Delete this member?')">Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <!-- If there are no users in the database -->
        <tr><td colspan="6" class="text-center">No users yet.</td></tr>
    <?php endif; ?>
</table>
<p>
    <a href="index.php">Go to Registration Page</a>
</p>
