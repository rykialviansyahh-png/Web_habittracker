<?php

$host = "sql102.infinityfree.com";
$dbname = "if0_42342724_habittracker";
$username = "if0_42342724";
$password = "m0HRxUoTDOd6nQ"; // Ganti dengan password hosting InfinityFree

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Koneksi database gagal: " . $e->getMessage());
}