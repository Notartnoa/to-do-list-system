<?php
include 'db.php';

// Ambil semua data todos
$sql = "SELECT * FROM todos ORDER BY created_at DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Todo List App</title>
    <link rel="stylesheet" href="./style.css">
    <!-- Fallback inline CSS jika file tidak ditemukan -->
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; padding: 20px; }
        .container { max-width: 600px; margin: 50px auto; background: white; border-radius: 15px; padding: 30px; box-shadow: 0 10px 40px rgba(0,0,0,0.2); }
        h1 { color: #333; text-align: center; margin-bottom: 30px; font-size: 32px; }
        .todo-form { display: flex; gap: 10px; margin-bottom: 30px; }
        .todo-form input[type="text"] { flex: 1; padding: 12px 15px; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 16px; }
        .todo-form button { padding: 12px 25px; background: #667eea; color: white; border: none; border-radius: 8px; font-size: 16px; cursor: pointer; }
        .todo-list { display: flex; flex-direction: column; gap: 12px; }
        .todo-item { display: flex; justify-content: space-between; align-items: center; padding: 15px; background: #f8f9fa; border-radius: 8px; border-left: 4px solid #667eea; }
        .todo-text { flex: 1; font-size: 16px; color: #333; }
        .todo-actions { display: flex; gap: 10px; }
        .btn-edit, .btn-delete { padding: 8px 15px; text-decoration: none; border-radius: 5px; font-size: 14px; color: white; }
        .btn-edit { background: #3498db; }
        .btn-delete { background: #e74c3c; }
        .empty { text-align: center; color: #95a5a6; font-size: 18px; padding: 30px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>📝 My Todo List</h1>
        
        <!-- Form Tambah Todo -->
        <form action="create.php" method="POST" class="todo-form">
            <input type="text" name="task" placeholder="Tambah tugas baru..." required>
            <button type="submit">Tambah</button>
        </form>

        <!-- Daftar Todo -->
        <div class="todo-list">
            <?php
            if (mysqli_num_rows($result) > 0) {
                while($row = mysqli_fetch_assoc($result)) {
                    echo '<div class="todo-item">';
                    echo '<div class="todo-text">' . htmlspecialchars($row['task']) . '</div>';
                    echo '<div class="todo-actions">';
                    echo '<a href="update.php?id=' . $row['id'] . '" class="btn-edit">Edit</a>';
                    echo '<a href="delete.php?id=' . $row['id'] . '" class="btn-delete" onclick="return confirm(\'Yakin hapus?\')">Hapus</a>';
                    echo '</div>';
                    echo '</div>';
                }
            } else {
                echo '<p class="empty">Belum ada tugas. Tambahkan sekarang!</p>';
            }
            ?>
        </div>
    </div>
</body>
</html>

<?php
mysqli_close($conn);
?>