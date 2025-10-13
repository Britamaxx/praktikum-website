<?php
session_start();
require 'koneksi.php';

// Cek login dan ID
if(!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit();
}

if(!isset($_GET['id'])) {
    header('Location: dashboard.php');
    exit();
}

$id = intval($_GET['id']);

// Hapus novel dari database
if ($id > 0) {
    $stmt = $conn->prepare("DELETE FROM novels WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
}

$conn->close();

// Redirect kembali ke dashboard
header('Location: dashboard.php');
exit();
?>