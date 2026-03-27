<?php
session_start();
include '../db3.php'; 

if (!isset($_SESSION['user_id'])) {
    header("Location: ../authr/Llogin3.php");
    exit;
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $user_id = $_SESSION['user_id'];
    $role = $_SESSION['role'];

    if ($role === 'admin') {
        $stmt = $pdo->prepare("DELETE FROM prompts WHERE id = ?");
        $stmt->execute([$id]);
    } else {
        $stmt = $pdo->prepare("DELETE FROM prompts WHERE id = ? AND user_id = ?");
        $stmt->execute([$id, $user_id]);
    }
}





if ($_SESSION['role'] === 'admin') {
    header("Location: ../admin/dashbord.php");
} else {
    header("Location: ../projectphpp/dashborddev.php");
}
exit;