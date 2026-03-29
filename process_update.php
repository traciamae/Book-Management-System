<?php
require '../config/db.php';
require '../helpers/auth.php';
require_login();

$user = current_user();
if ($user['role'] !== 'admin') {
    header("Location: /Book_Management_System/pages/index.php?error=Access denied");
    exit();
}

$id = $_POST['id'] ?? null;
$role = $_POST['role'] ?? '';

if (!$id || !in_array($role, ['admin', 'staff'])) {
    header("Location: /Book_Management_System/pages/list_users.php?error=Invalid input");
    exit();
}

if ($id == $user['id']) {
    header("Location: /Book_Management_System/pages/list_users.php?error=You cannot change your own role");
    exit();
}

$stmt = $conn->prepare("UPDATE users SET role=? WHERE id=?");
$stmt->bind_param("si", $role, $id);
$stmt->execute();
$stmt->close();

header("Location: /Book_Management_System/pages/list_users.php?msg=Role updated successfully");
exit();
?>