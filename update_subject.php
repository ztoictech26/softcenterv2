<?php
include "config/db.php";

if ($_SESSION['role'] !== 'admin') {
    exit("Access denied");
}

if (!isset($_POST['id'], $_POST['name'], $_POST['description'])) {
    exit("Invalid request");
}

$id   = intval($_POST['id']);
$name = trim($_POST['name']);
$desc = trim($_POST['description']);

$stmt = $conn->prepare(
    "UPDATE subjects SET name = ?, description = ? WHERE id = ?"
);
$stmt->bind_param("ssi", $name, $desc, $id);
$stmt->execute();

header("Location: /dashboard.php");
exit;
