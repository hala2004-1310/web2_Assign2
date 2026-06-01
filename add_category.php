<?php
session_start();
require 'config.php';
include 'menu.php';

$message = "";
if (isset($_POST['add'])) {
    $cat_name = $_POST['cat_name']; 
    $stmt = $conn->prepare("INSERT INTO categories (category_name) VALUES (:name)");
    if ($stmt->execute(['name' => $cat_name])) {
        $message = "<p class='msg success'>Category added successfully!</p>";
    } else {
        $message = "<p class='msg error'>Error adding category!</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Category</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, sans-serif; background-color: #f4f7f6; margin: 0; padding: 20px; }
        
        .container { 
            max-width: 450px; 
            margin: 50px auto; 
            background: white; 
            padding: 30px; 
            border-radius: 12px; 
            box-shadow: 0 5px 15px rgba(0,0,0,0.1); 
        }
        
        h2 { text-align: center; color: #333; margin-bottom: 25px; }
        
        input[type="text"] { 
            width: 100%; 
            padding: 12px; 
            margin-bottom: 20px; 
            border: 1px solid #ddd; 
            border-radius: 6px; 
            box-sizing: border-box; 
        }
        
        button { 
            width: 100%; 
            padding: 12px; 
            background-color: #2c3e50; 
            color: white; 
            border: none; 
            border-radius: 6px; 
            cursor: pointer; 
            font-size: 16px; 
            transition: 0.3s; 
        }
        
        button:hover { background-color: #34495e; }
        .msg { padding: 10px; border-radius: 6px; text-align: center; margin-bottom: 20px; }
        .success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .error { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
    </style>
</head>
<body>

    <div class="container">
        <?php echo $message; ?>
        <form method="POST">
            <h2>Add New Category</h2>
            <input type="text" name="cat_name" placeholder="Category Name" required>
            <button type="submit" name="add">Save Category</button>
        </form>
    </div>

</body>
</html>