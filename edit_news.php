<?php
session_start();
require 'config.php';
include 'menu.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$row = ['title' => '', 'details' => ''];

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $conn->prepare("SELECT * FROM news WHERE id = :id");
    $stmt->execute(['id' => $id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
}

if (isset($_POST['update'])) {
    $title = $_POST['title'];
    $details = $_POST['details'];
    
    $stmt = $conn->prepare("UPDATE news SET title = :title, details = :details WHERE id = :id");
    $stmt->execute(['title' => $title, 'details' => $details, 'id' => $id]);
    
    header("Location: view_news.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit News</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f4f7f6; padding: 20px; }
        .container { max-width: 600px; margin: 40px auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        h2 { text-align: center; color: #333; margin-bottom: 25px; }
        label { font-weight: bold; display: block; margin-top: 15px; margin-bottom: 5px; }
        input[type="text"], textarea { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; }
        textarea { height: 150px; resize: vertical; }
        button { width: 100%; padding: 12px; background-color: #ffc107; border: none; border-radius: 6px; color: #333; font-weight: bold; cursor: pointer; margin-top: 20px; transition: 0.3s; }
        button:hover { background-color: #e0a800; }
    </style>
</head>
<body>

<div class="container">
    <h2>Edit News</h2>
    <form method="POST">
        <label>Title:</label>
        <input type="text" name="title" value="<?php echo htmlspecialchars($row['title']); ?>" required>
        
        <label>Details:</label>
        <textarea name="details" required><?php echo htmlspecialchars($row['details']); ?></textarea>
        
        <button type="submit" name="update">Update News</button>
    </form>
</div>

</body>
</html>