<?php
session_start();
session_unset();
session_destroy();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Logging Out...</title>
    <style>
        body { 
            font-family: 'Segoe UI', Tahoma, sans-serif; 
            background-color: #f4f7f6; 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            height: 100vh; 
            margin: 0; 
        }
        .logout-box { 
            background: white; 
            padding: 40px; 
            border-radius: 12px; 
            box-shadow: 0 4px 15px rgba(0,0,0,0.1); 
            text-align: center; 
        }
        h2 { color: #333; }
        p { color: #666; }
    </style>
    <meta http-equiv="refresh" content="2;url=login.php">
</head>
<body>

<div class="logout-box">
    <h2>Logging Out</h2>
    <p>Please wait, you are being logged out...</p>
</div>

</body>
</html>