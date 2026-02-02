<?php
$conn = new mysqli(
    "sql211.infinityfree.com",
    "if0_41050802",
    "softcenter0897",
    "if0_41050802_fileportal"
);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
session_start();

$role = $_SESSION['role'] ?? 'user';
