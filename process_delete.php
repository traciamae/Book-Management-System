<?php
require '../config/db.php';
require '../helpers/auth.php';
require_login();

$user = current_user();
if ($user['role'] !== 'admin') {
    header("Location: /Book_Management_System/pages/index.php?error=Access denied. Only admins can delete records.");
    exit();
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: /Book_Management_System/pages/index.php?error=Invalid ID");
    exit();
}

$id = $_GET['id'];

$stmt = $conn->prepare("DELETE FROM books WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->close();

header("Location: /Book_Management_System/pages/index.php?msg=Book deleted successfully");
exit();
?>