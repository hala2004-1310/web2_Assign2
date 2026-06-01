<?php
session_start(); 
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require 'config.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, sans-serif; background-color: #f4f7f6; margin: 0; }
        
        .container { max-width: 900px; margin: 50px auto; padding: 20px; }
        
        .welcome-card { 
            background: #ffffff; 
            padding: 40px; 
            border-radius: 15px; 
            box-shadow: 0 10px 25px rgba(0,0,0,0.05); 
            text-align: center;
        }
        
        h2 { color: #2c3e50; margin-bottom: 10px; }
        p { color: #7f8c8d; font-size: 18px; }
        
        .dashboard-info { 
            margin-top: 30px; 
            padding: 20px; 
            border-top: 2px solid #eee; 
            color: #555;
        }
        
      
        .welcome-card { animation: fadeIn 0.8s ease-in-out; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body>

    <?php include 'menu.php'; ?>

    <div class="container">
        <div class="welcome-card">
            <h2>Welcome back, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</h2>
            <p>Your control panel is ready to manage your content.</p>
            
            <div class="dashboard-info">
                <p>Use the navigation menu above to add news or categories to your website.</p>
            </div>
        </div>
    </div>

</body>
</html>