<?php
session_start();
$pdo = new PDO("mysql:host=localhost;dbname=User_Manager;charset=utf8","root","");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['ids'])) {
    $ids = $_POST['ids'];
    $placeholders = implode(',', array_fill(0, count($ids), '?'));

    $stmt = $pdo->prepare("DELETE FROM user_account WHERE id IN ($placeholders) AND status='Unverified'");
    $stmt->execute($ids);

    $_SESSION['status_message'] = count($ids) . " unverified users deleted.";
}

header("Location: index.php");
exit();
