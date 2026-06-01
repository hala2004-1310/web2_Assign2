<?php
session_start();
require 'config.php';
include 'menu.php'; 

try {
    $stmt = $conn->prepare("SELECT * FROM news WHERE status = 'active'");
    $stmt->execute();
    $news_list = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View All News</title>
    <style>
        
        body { font-family: 'Segoe UI', Tahoma, sans-serif; background-color: #f4f7f6; margin: 0; padding-bottom: 50px; }
        .container { max-width: 1000px; margin: 20px auto; background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        h2 { text-align: center; color: #333; margin-bottom: 25px; }

       
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background-color: #2c3e50; color: white; padding: 15px; text-align: left; }
        td { padding: 12px; border-bottom: 1px solid #eee; vertical-align: middle; }
        tr:hover { background-color: #f9f9f9; }

      
        .news-img { border-radius: 8px; object-fit: cover; transition: transform 0.3s; }
        .news-img:hover { transform: scale(1.1); }

       
        .btn-edit { color: #27ae60; text-decoration: none; font-weight: bold; margin-right: 10px; }
        .btn-delete { color: #e74c3c; text-decoration: none; font-weight: bold; }
        .btn-edit:hover { color: #2ecc71; }
        .btn-delete:hover { color: #c0392b; }
    </style>
</head>
<body>
<div class="container">
    <h2>All News</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Details</th>
            <th>Image</th>
            <th>Actions</th> 
        </tr>
        <?php foreach($news_list as $row) { ?>
        <tr>
            <td><?php echo htmlspecialchars($row['id']); ?></td>
            <td><strong><?php echo htmlspecialchars($row['title']); ?></strong></td>
            <td><?php echo htmlspecialchars(substr($row['details'], 0, 80)) . '...'; ?></td>
            <td>
                <img src="<?php echo htmlspecialchars($row['image']); ?>" width="80" height="80" alt="News Image" class="news-img">
            </td>
            <td>
                <a href="edit_news.php?id=<?php echo $row['id']; ?>" class="btn-edit">Edit</a>
                <a href="delete_news.php?id=<?php echo $row['id']; ?>" class="btn-delete" onclick="return confirm('Are you sure?')">Delete</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>
</body>
</html>