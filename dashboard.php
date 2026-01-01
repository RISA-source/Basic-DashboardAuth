<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: index.php');
    exit;
}

// Get theme from cookie, default to light mode
$theme = isset($_COOKIE['theme']) ? $_COOKIE['theme'] : 'light';

// Set colors based on theme
if ($theme === 'dark') {
    $bg_color = '#1a1a1a';
    $text_color = '#ffffff';
    $container_bg = '#2d2d2d';
    $card_bg = '#3a3a3a';
} else {
    $bg_color = '#f5f5f5';
    $text_color = '#333333';
    $container_bg = '#ffffff';
    $card_bg = '#f9f9f9';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Student Portal</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: Arial, sans-serif;
            background-color: <?php echo $bg_color; ?>;
            color: <?php echo $text_color; ?>;
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 1000px;
            margin: 0 auto;
        }
        
        .header {
            background: <?php echo $container_bg; ?>;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .header h1 {
            font-size: 28px;
        }
        
        .nav {
            background: <?php echo $container_bg; ?>;
            padding: 15px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        
        .nav-links {
            display: flex;
            gap: 20px;
            list-style: none;
            flex-wrap: wrap;
        }
        
        .nav-links a {
            color: #667eea;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 5px;
            transition: background 0.3s;
        }
        
        .nav-links a:hover {
            background: <?php echo $card_bg; ?>;
        }
        
        .welcome-card {
            background: <?php echo $container_bg; ?>;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        
        .welcome-card h2 {
            margin-bottom: 15px;
            color: <?php echo $text_color; ?>;
        }
        
        .welcome-card p {
            line-height: 1.6;
            color: <?php echo $text_color; ?>;
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }
        
        .info-card {
            background: <?php echo $card_bg; ?>;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .info-card h3 {
            margin-bottom: 10px;
            color: #667eea;
        }
        
        .logout-btn {
            padding: 10px 20px;
            background: #dc3545;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: background 0.3s;
        }
        
        .logout-btn:hover {
            background: #c82333;
        }
        
        .theme-badge {
            display: inline-block;
            padding: 5px 15px;
            background: #667eea;
            color: white;
            border-radius: 20px;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div>
                <h1>Student Portal Dashboard</h1>
                <p>Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?>!</p>
            </div>
            <div>
                <span class="theme-badge">Theme: <?php echo ucfirst($theme); ?></span>
                <a href="logout.php" class="logout-btn">Logout</a>
            </div>
        </div>
        
        <nav class="nav">
            <ul class="nav-links">
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="preference.php">Theme Preference</a></li>
            </ul>
        </nav>
        
        <div class="welcome-card">
            <h2>Welcome to Your Dashboard!</h2>
            <p>Hello, <strong><?php echo htmlspecialchars($_SESSION['name']); ?></strong> (ID: <?php echo htmlspecialchars($_SESSION['student_id']); ?>)</p>
            <p>This is your personalized student grade portal. You can view your information and customize your experience using the navigation links above.</p>
        </div>
        
        <div class="info-grid">
            <div class="info-card">
                <h3>Session Information</h3>
                <p><strong>Student ID:</strong> <?php echo htmlspecialchars($_SESSION['student_id']); ?></p>
                <p><strong>Name:</strong> <?php echo htmlspecialchars($_SESSION['name']); ?></p>
                <p><strong>Status:</strong> Active Session</p>
            </div>
            
            <div class="info-card">
                <h3>Theme Settings</h3>
                <p><strong>Current Theme:</strong> <?php echo ucfirst($theme); ?> Mode</p>
                <p>You can change your theme preference from the Theme Preference page.</p>
            </div>
            
            <div class="info-card">
                <h3>Quick Actions</h3>
                <p>• <a href="preference.php" style="color: #667eea;">Change Theme</a></p>
                <p>• <a href="logout.php" style="color: #667eea;">Logout</a></p>
            </div>
        </div>
    </div>
</body>
</html>