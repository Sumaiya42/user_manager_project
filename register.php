<?php
session_start();
$pdo = new PDO("mysql:host=localhost;dbname=User_Manager;charset=utf8","root","");

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = $_POST['name'] ?? '';
    $email    = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if ($name && $email && $password) {
        // Check if email already exists
        $stmt = $pdo->prepare("SELECT id FROM user_account WHERE email=?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $message = "Email already registered!";
        } else {
            $created_at = date("Y-m-d H:i:s");
            $stmt = $pdo->prepare("INSERT INTO user_account (name,email,password,status,created_at) VALUES (?,?,?,?,?)");
            $stmt->execute([$name, $email, $password, 'Unverified', $created_at]);

            // Generate a simple verification token
            $user_id = $pdo->lastInsertId();
            $token = md5(uniqid($user_id, true));

            // Save token in a temporary table or for simplicity we use user_id as GET param
            $verification_link = "http://localhost/User_Manager/verify.php?id=$user_id&token=$token";

            // Here we can send email using mail() or just display the link
            $message = "Registered successfully! Click this link to verify: <a href='$verification_link'>Verify Email</a>";
        }
    } else {
        $message = "All fields are required!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h3>Register</h3>
    <?php if($message): ?>
        <div class="alert alert-info"><?= $message ?></div>
    <?php endif; ?>
    <form method="POST">
        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <button class="btn btn-primary">Register</button>
    </form>
    <p class="mt-3">Already registered? <a href="login.php">Login here</a></p>
</div>
</body>
</html>
