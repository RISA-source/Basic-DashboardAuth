<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

$success = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $theme = $_POST['theme'];
    
    // Set cookie for 30 days
    setcookie('theme', $theme, time() + (86400 * 30), '/');
    
    $success = 'Theme preference saved successfully!';
    
    // Update the current theme variable immediately
    $_COOKIE['theme'] = $theme;
}

// Get current theme from cookie, default to light
$current_theme = isset($_COOKIE['theme']) ? $_COOKIE['theme'] : 'light';

// Set colors based on theme
if ($current_theme === 'dark') {
    $bg_color = '#1a1a1a';
    $text_color = '#ffffff';
    $container_bg = '#2d2d2d';
    $input_bg = '#3a3a3a';
    $input_border = '#555555';
} else {
    $bg_color = '#f5f5f5';
    $text_color = '#333333';
    $container_bg = '#ffffff';
    $input_bg = '#ffffff';
    $input_border = '#dddddd';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Theme Preference - Student Portal</title>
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
            max-width: 600px;
            margin: 0 auto;
        }
        
        .header {
            background: <?php echo $container_bg; ?>;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        
        .header h1 {
            font-size: 28px;
            margin-bottom: 10px;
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
            background: <?php echo $input_bg; ?>;
        }
        
        .preference-card {
            background: <?php echo $container_bg; ?>;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .preference-card h2 {
            margin-bottom: 20px;
            color: <?php echo $text_color; ?>;
        }
        
        .form-group {
            margin-bottom: 25px;
        }
        
        label {
            display: block;
            margin-bottom: 10px;
            font-weight: bold;
            color: <?php echo $text_color; ?>;
        }
        
        select {
            width: 100%;
            padding: 12px;
            border: 1px solid <?php echo $input_border; ?>;
            border-radius: 5px;
            font-size: 16px;
            background-color: <?php echo $input_bg; ?>;
            color: <?php echo $text_color; ?>;
            cursor: pointer;
        }
        
        select:focus {
            outline: none;
            border-color: #667eea;
        }
        
        button {
            width: 100%;
            padding: 12px;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.3s;
        }
        
        button:hover {
            background: #5568d3;
        }
        
        .message {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            text-align: center;
        }
        
        .success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .current-theme {
            padding: 15px;
            background: <?php echo $input_bg; ?>;
            border: 1px solid <?php echo $input_border; ?>;
            border-radius: 5px;
            margin-bottom: 25px;
        }
        
        .current-theme p {
            margin: 5px 0;
        }
        
        .theme-preview {
            display: flex;
            gap: 20px;
            margin-top: 15px;
        }
        
        .theme-box {
            flex: 1;
            padding: 20px;
            border-radius: 5px;
            text-align: center;
            border: 2px solid <?php echo $input_border; ?>;
        }
        
        .theme-box.light {
            background: #ffffff;
            color: #333333;
        }
        
        .theme-box.dark {
            background: #1a1a1a;
            color: #ffffff;
        }
        
        .theme-box h4 {
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Theme Preference</h1>
            <p>Customize your viewing experience</p>
        </div>
        
        <nav class="nav">
            <ul class="nav-links">
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="preference.php">Theme Preference</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </nav>
        
        <div class="preference-card">
            <h2>Choose Your Theme</h2>
            
            <?php if ($success): ?>
                <div class="message success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <div class="current-theme">
                <p><strong>Current Theme:</strong> <?php echo ucfirst($current_theme); ?> Mode</p>
                <p><small>Your theme preference is saved in a cookie and will persist for 30 days.</small></p>
            </div>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="theme">Select Theme:</label>
                    <select id="theme" name="theme">
                        <option value="light" <?php echo ($current_theme === 'light') ? 'selected' : ''; ?>>Light Mode</option>
                        <option value="dark" <?php echo ($current_theme === 'dark') ? 'selected' : ''; ?>>Dark Mode</option>
                    </select>
                </div>
                
                <button type="submit">Save Preference</button>
            </form>
            
            <div class="theme-preview">
                <div class="theme-box light">
                    <h4>Light Mode</h4>
                    <p>Easy on the eyes during the day</p>
                </div>
                <div class="theme-box dark">
                    <h4>Dark Mode</h4>
                    <p>Perfect for night viewing</p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>