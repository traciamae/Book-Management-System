<?php
$conn = new mysqli("localhost", "root", "@TraciaMae129", "book_db");

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
?>