<?php
session_start();
require 'config.php';
include 'menu.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$stmt = $conn->query("SELECT * FROM categories");
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

$message = ""; 

if (isset($_POST['submit'])) {
    $title = $_POST['title'];
    $details = $_POST['details'];
    $cat_id = (int)$_POST['category_id'];
    $user_id = $_SESSION['user_id']; 

    $image_name = $_FILES['news_image']['name'];
    $image_tmp = $_FILES['news_image']['tmp_name'];
    $upload_dir = "uploads/"; 
    if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
    
    $image_path = $upload_dir . time() . "_" . preg_replace("/[^a-zA-Z0-9.]/", "", $image_name);

    if (move_uploaded_file($image_tmp, $image_path)) {
        $sql = "INSERT INTO news (title, details, category_id, user_id, image, status) 
                VALUES (:title, :details, :cat_id, :user_id, :image, 'active')";
        
        $stmt = $conn->prepare($sql);
        if ($stmt->execute([
            ':title' => $title,
            ':details' => $details,
            ':cat_id' => $cat_id,
            ':user_id' => $user_id,
            ':image' => $image_path
        ])) {
            $message = "<p class='msg success'>News added successfully!</p>";
        } else {
            $message = "<p class='msg error'>Error saving to database.</p>";
        }
    } else {
        $message = "<p class='msg error'>Failed to upload image.</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add News</title>
    <style>
        body { font-family: sans-serif; background: #f4f7f6; padding: 20px; }
        .container { background: white; max-width: 600px; margin: auto; padding: 30px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        h2 { text-align: center; color: #333; }
        label { font-weight: bold; display: block; margin-top: 15px; }
        input[type="text"], select, textarea { width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background: #28a745; color: white; border: none; border-radius: 5px; margin-top: 20px; cursor: pointer; font-size: 16px; }
        button:hover { background: #218838; }
        .msg { padding: 10px; text-align: center; border-radius: 5px; margin-bottom: 20px; }
        .success { background: #d4edda; color: #155724; }
        .error { background: #f8d7da; color: #721c24; }
    </style>
</head>
<body>

<div class="container">
    <h2>Add New News</h2>
    <?php echo $message; ?>
    
    <form method="POST" action="" enctype="multipart/form-data">
        <label>News Title:</label>
        <input type="text" name="title" required>
        
        <label>Select Category:</label>
        <select name="category_id" required>
            <?php foreach($categories as $cat) { ?>
                <option value="<?php echo $cat['id']; ?>"><?php echo $cat['category_name']; ?></option>
            <?php } ?>
        </select>

        <label>Image:</label>
        <input type="file" name="news_image" accept="image/*" required>

        <label>Details:</label>
        <textarea name="details" rows="5" required></textarea>
        
        <button type="submit" name="submit">Add News</button>
    </form>
</div>

<script>
    const imageInput = document.querySelector('input[name="news_image"]');
    const preview = document.createElement('img');
    preview.style.maxWidth = '200px';
    preview.style.marginTop = '10px';
    preview.style.display = 'block';
    imageInput.parentNode.appendChild(preview);

    imageInput.addEventListener('change', function() {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) { preview.src = e.target.result; }
            reader.readAsDataURL(file);
        }
    });
</script>
</body>
</html>