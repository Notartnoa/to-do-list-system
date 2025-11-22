<?php
// Tampilkan error untuk debugging (hapus di production)
ini_set('display_errors', 1);
error_reporting(E_ALL);

include 'db.php';

// Cek koneksi database
if (!$conn) {
    die("Database connection failed");
}

if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // Sanitize sebagai integer
    
    // Gunakan prepared statement untuk keamanan
    $sql = "DELETE FROM todos WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $id);
        
        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            mysqli_close($conn);
            header("Location: index.php");
            exit();
        } else {
            echo "Error deleting: " . mysqli_stmt_error($stmt);
        }
        mysqli_stmt_close($stmt);
    } else {
        echo "Error preparing statement: " . mysqli_error($conn);
    }
} else {
    // Tidak ada ID, redirect ke index
    header("Location: index.php");
    exit();
}

mysqli_close($conn);
?>