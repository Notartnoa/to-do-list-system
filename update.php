<?php
// Tampilkan error untuk debugging (hapus di production)
ini_set('display_errors', 1);
error_reporting(E_ALL);

include 'db.php';

// Cek koneksi database
if (!$conn) {
    die("Database connection failed");
}

// Cek apakah ada ID
if (!isset($_GET['id']) && !isset($_POST['id'])) {
    header("Location: index.php");
    exit();
}

$todo = null;

// Proses UPDATE jika method POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = intval($_POST['id']); // Sanitize sebagai integer
    $task = mysqli_real_escape_string($conn, $_POST['task']);
    
    $sql = "UPDATE todos SET task = '$task' WHERE id = $id";
    
    if (mysqli_query($conn, $sql)) {
        mysqli_close($conn);
        header("Location: index.php");
        exit();
    } else {
        echo "Error updating: " . mysqli_error($conn);
    }
}

// Ambil data todo yang akan diedit (GET request)
if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['id'])) {
    $id = intval($_GET['id']); // Sanitize sebagai integer
    
    $sql = "SELECT * FROM todos WHERE id = $id";
    $result = mysqli_query($conn, $sql);
    
    if ($result && mysqli_num_rows($result) > 0) {
        $todo = mysqli_fetch_assoc($result);
    } else {
        // Todo tidak ditemukan
        mysqli_close($conn);
        header("Location: index.php");
        exit();
    }
}

// Pastikan $todo ada sebelum render HTML
if ($todo === null && $_SERVER["REQUEST_METHOD"] == "GET") {
    mysqli_close($conn);
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Todo</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; padding: 20px; }
        .container { max-width: 600px; margin: 50px auto; background: white; border-radius: 15px; padding: 30px; box-shadow: 0 10px 40px rgba(0,0,0,0.2); }
        h1 { color: #333; text-align: center; margin-bottom: 30px; font-size: 32px; }
        .todo-form { display: flex; gap: 10px; margin-bottom: 30px; flex-wrap: wrap; }
        .todo-form input[type="text"] { flex: 1; padding: 12px 15px; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 16px; min-width: 200px; }
        .todo-form input[type="text"]:focus { outline: none; border-color: #667eea; }
        .todo-form button { padding: 12px 25px; background: #667eea; color: white; border: none; border-radius: 8px; font-size: 16px; cursor: pointer; }
        .todo-form button:hover { background: #5568d3; }
        .btn-cancel { padding: 12px 25px; background: #95a5a6; color: white; text-decoration: none; border-radius: 8px; display: inline-block; }
        .btn-cancel:hover { background: #7f8c8d; }
    </style>
</head>
<body>
    <div class="container">
        <h1>✏️ Edit Todo</h1>
        
        <form action="update.php" method="POST" class="todo-form">
            <input type="hidden" name="id" value="<?php echo htmlspecialchars($todo['id']); ?>">
            <input type="text" name="task" value="<?php echo htmlspecialchars($todo['task']); ?>" required>
            <button type="submit">Update</button>
            <a href="index.php" class="btn-cancel">Batal</a>
        </form>
    </div>
</body>
</html>

<?php
mysqli_close($conn);
?>