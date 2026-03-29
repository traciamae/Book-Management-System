<?php
require '../config/db.php';
require '../helpers/session.php';

$full_name = trim($_POST['full_name'] ?? '');
$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';
$confirm = $_POST['confirm_password'] ?? '';

$errors = [];

if (!$full_name || !$username || !$password || !$confirm)
    $errors[] = "All fields are required.";

if ($password !== $confirm)
    $errors[] = "Passwords do not match.";

if (strlen($password) < 8)
    $errors[] = "Password must be at least 8 characters.";

if (!preg_match("/^[a-zA-Z0-9_.]+$/", $username))
    $errors[] = "Username can only contain letters, numbers, underscores, or periods.";

$stmt = $conn->prepare("SELECT id FROM users WHERE username=?");
$stmt->bind_param("s", $username);
$stmt->execute();
$stmt->store_result();
if ($stmt->num_rows > 0)
    $errors[] = "Username already exists.";
$stmt->close();

if ($errors) {
    header("Location: /Book_Management_System/pages/register.php?error=" . urlencode(implode(" ", $errors)));
    exit();
}

$hash = password_hash($password, PASSWORD_DEFAULT);
$stmt = $conn->prepare("INSERT INTO users (username, password, full_name, role) VALUES (?, ?, ?, 'staff')");
$stmt->bind_param("sss", $username, $hash, $full_name);
$stmt->execute();
$user_id = $conn->insert_id;
$stmt->close();

session_set('user', [
    'id' => $user_id,
    'username' => $username,
    'full_name' => $full_name,
    'role' => 'staff'
]);
session_regenerate();

header("Location: /Book_Management_System/pages/index.php?msg=Welcome!");
exit();
?>