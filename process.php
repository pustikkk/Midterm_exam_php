<?php
include 'connect.php';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Trim input values to remove extra spaces
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);

    if ($first_name === null || $first_name === '') {
        $errors[] = "First Name is required.";
    }

    if ($last_name === null || $last_name === '') {
        $errors[] = "Last Name is required.";
    }

// Email: required + format check
    if ($email === null || $email === '') {
        $errors[] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Email must be a valid email address.";
    }

// Phone: required + simple regex format check
    if ($phone === null || $phone === '') {
        $errors[] = "Phone number is required.";
    } elseif (!filter_var($phone, FILTER_VALIDATE_REGEXP, [
        'options' => ['regexp' => '/^[0-9\-\+\(\)\s]{7,25}$/']
    ])) {
        $errors[] = "Phone number format is invalid.";
    }

    if (!empty($errors)) {
        echo "<h2>Please fix the following:</h2>";
        echo "<ul>";
        foreach ($errors as $error) {
            // htmlspecialchars() prevents any unexpected HTML from being rendered
            echo "<li>" . htmlspecialchars($error) . "</li>";
        }
        echo "</ul>";
        echo "</div>";
        echo "<a href='index.php'>Get back to Registration Page</a>";
        exit;
    }

    $stmt = $pdo->prepare("INSERT INTO  registrations(first_name, last_name, email, phone) VALUES (:first_name, :last_name, :email, :phone)");
    $stmt->execute(
        [':first_name' => $first_name,
            ':last_name' =>$last_name,
            ':email'=>$email,
            ':phone'=>$phone
        ]);
    // reload the page
    header('Location: index.php');
    exit;
}
?>
