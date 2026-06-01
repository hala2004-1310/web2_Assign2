<?php
require 'config.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "UPDATE news SET status = 'deleted' WHERE id = :id";
    $stmt = $conn->prepare($sql);
    
    if ($stmt->execute([':id' => $id])) {
        header("Location: view_news.php");
        exit();
    } else {
        $error_message = "Error deleting record!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Delete News</title>
    <style>
        body { font-family: sans-serif; background-color: #f4f4f4; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .error-box { background: #f8d7da; color: #721c24; padding: 20px; border-radius: 8px; border: 1px solid #f5c6cb; text-align: center; }
    </style>
</head>
<body>

<?php if (isset($error_message)): ?>
    <div class="error-box">
        <h2>Error</h2>
        <p><?php echo $error_message; ?></p>
        <a href="view_news.php">Back to News</a>
    </div>
<?php endif; ?>

</body>
</html>