<?php
$pdo = new PDO("mysql:host=localhost;dbname=User_Manager;charset=utf8", "root", "");

if (!empty($_POST['ids'])) {
    $ids = implode(",", array_map('intval', $_POST['ids']));
    $pdo->query("UPDATE user_account SET status='blocked' WHERE id IN ($ids)");
}

header("Location: index.php");
exit();
