<?php
// Tampilkan error untuk debugging (hapus di production)
ini_set('display_errors', 1);
error_reporting(E_ALL);

include 'db.php';

// Cek koneksi database
if (!$conn) {
    die("Database connection failed");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Cek apakah task ada dan tidak kosong
    if (!isset($_POST['task']) || empty(trim($_POST['task']))) {
        header("Location: index.php");
        exit();
    }
    
    $task = mysqli_real_escape_string($conn, trim($_POST['task']));
    
    // Gunakan prepared statement untuk keamanan
    $sql = "INSERT INTO todos (task) VALUES (?)";
    $stmt = mysqli_prepare($conn, $sql);
    
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "s", $task);
        
        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            mysqli_close($conn);
            header("Location: index.php");
            exit();
        } else {
            echo "Error creating todo: " . mysqli_stmt_error($stmt);
        }
        mysqli_stmt_close($stmt);
    } else {
        echo "Error preparing statement: " . mysqli_error($conn);
    }
} else {
    // Bukan POST request, redirect ke index
    header("Location: index.php");
    exit();
}

mysqli_close($conn);
?>