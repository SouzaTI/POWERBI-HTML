<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'god') {
    header('Location: onepage.php');
    exit;
}

if (isset($_POST['user_id'], $_POST['role'])) {
    require_once __DIR__ . '/db.php';
    $user_id = intval($_POST['user_id']);
    $role = $conn->real_escape_string($_POST['role']);
    $conn->query("UPDATE users SET role='$role' WHERE id=$user_id");
    $conn->close();
    header("Location: onepage.php?updated=$user_id#userModal");
    exit;
} else {
    header('Location: onepage.php');
    exit;
}
?>