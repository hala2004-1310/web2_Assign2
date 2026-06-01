<?php
session_start();
require 'config.php'; 
include 'menu.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
try {
    $stmt = $conn->prepare("SELECT * FROM news WHERE status = 'deleted'");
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
    <title>Deleted News</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, sans-serif; background-color: #f4f7f6; margin: 0; padding: 20px; }
        .container { max-width: 900px; margin: auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        h2 { text-align: center; color: #333; margin-bottom: 20px; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background-color: #dc3545; color: white; padding: 12px; text-align: left; }
        td { padding: 12px; border-bottom: 1px solid #ddd; }
        tr:hover { background-color: #f1f1f1; }
        .empty-msg { text-align: center; color: #777; padding: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Deleted News</h2>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Details</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                if (count($news_list) > 0) {
                    foreach ($news_list as $row) { ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['id']); ?></td>
                            <td><?php echo htmlspecialchars($row['title']); ?></td>
                            <td><?php echo htmlspecialchars(substr($row['details'], 0, 100)) . '...'; ?></td>
                        </tr>
                    <?php } 
                } else {
                    echo "<tr><td colspan='3' class='empty-msg'>No deleted news found.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>