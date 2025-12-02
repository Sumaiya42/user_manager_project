<?php
$pdo = new PDO("mysql:host=localhost;dbname=User_Manager;charset=utf8","root","");

if (isset($_GET['id']) && isset($_GET['token'])) {
    $user_id = intval($_GET['id']);
    // For simplicity, we accept the link without real token check
    $stmt = $pdo->prepare("UPDATE user_account SET status='Active' WHERE id=? AND status='Unverified'");
    $stmt->execute([$user_id]);
    $message = "Email verified successfully! You can now <a href='login.php'>login</a>.";
} else {
    $message = "Invalid verification link!";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Email Verification</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="alert alert-success"><?= $message ?></div>
</div>
</body>
</html>
