<?php
// Konfigurasi Database Azure MySQL
$host = "todo-list-server.mysql.database.azure.com";
$username = "oxagiqhqxw";
$password = 'q9mt2w$prj$S6qy4';
$database = "todo-list-database";

// Inisialisasi koneksi
$conn = mysqli_init();

if (!$conn) {
    die("mysqli_init failed");
}

// Set SSL options untuk Azure MySQL
mysqli_ssl_set($conn, NULL, NULL, NULL, NULL, NULL);

// Koneksi dengan SSL
if (!mysqli_real_connect($conn, $host, $username, $password, $database, 3306, NULL, MYSQLI_CLIENT_SSL)) {
    die("Database Error: " . mysqli_connect_error());
}

// Set charset UTF-8
mysqli_set_charset($conn, "utf8");