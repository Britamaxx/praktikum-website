<?php
// koneksi.php

// Konfigurasi Database
$servername = "localhost";    // Server database, biasanya 'localhost'
$username_db = "root";        // Username database
$password_db = "";            // Password database (kosongkan jika tidak ada)
$database = "novely_db";      // Nama database

// Membuat koneksi ke database
$conn = new mysqli($servername, $username_db, $password_db, $database);

// Memeriksa koneksi
if ($conn->connect_error) {
    // Jika koneksi gagal, hentikan skrip dan tampilkan pesan error
    die("Koneksi database gagal: " . $conn->connect_error);
}
?>