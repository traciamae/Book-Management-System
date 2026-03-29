<?php
require '../config/db.php';
require '../helpers/session.php';

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if (!$username || !$password) {
    header("Location: /Book_Management_System/pages/login.php?error=All fields are required");
    exit();
}

$stmt = $conn->prepare("SELECT id, username, password, full_name, role FROM users WHERE username=?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

if ($user && password_verify($password, $user['password'])) {
    session_set('user', [
        'id' => $user['id'],
        'username' => $user['username'],
        'full_name' => $user['full_name'],
        'role' => $user['role']
    ]);
    session_regenerate();

    header("Location: /Book_Management_System/pages/index.php");
    exit();
} else {
    header("Location: /Book_Management_System/pages/login.php?error=Invalid credentials");
    exit();
}
?>