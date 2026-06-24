<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HealthyBite - Home</title>
    <link rel="stylesheet" href="style.css">
    <style>

        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4fdf4; 
        }
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 50px;
            background-color: white;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        }
        .logo {
            height: 60px;
            cursor: pointer;
        }
        .nav-buttons a {
            text-decoration: none;
            margin-left: 15px;
            font-size: 16px;
            font-weight: bold;
            color: #333;
            padding: 10px 20px;
            border-radius: 8px;
            transition: 0.3s;
        }
        .nav-buttons .login-btn {
            background-color: #e8f5e9;
            color: #2e7d32;
        }
        .nav-buttons .signup-btn {
            background-color: #2e7d32;
            color: white;
        }
        .nav-buttons a:hover {
            opacity: 0.8;
        }
        .hero-section {
            text-align: center;
            padding: 12vh 20px;
        }
        .hero-section h1 {
            font-size: 3.5rem;
            color: #1b5e20;
            margin-bottom: 20px;
        }
        .hero-section p {
            font-size: 1.2rem;
            color: #555;
            max-width: 600px;
            margin: 0 auto 40px;
            line-height: 1.6;
        }
        .start-btn {
            display: inline-block;
            background-color: #2e7d32;
            color: white;
            font-size: 1.2rem;
            padding: 15px 40px;
            text-decoration: none;
            border-radius: 30px;
            font-weight: bold;
            box-shadow: 0 4px 10px rgba(46, 125, 50, 0.3);
            transition: transform 0.2s;
        }
        .start-btn:hover {
            transform: translateY(-3px);
        }
    </style>
</head>
<body>
<div id="splash-screen">
    <img src="images/logo.png" class="splash-logo" alt="Logo">
</div>
    <nav class="navbar">
        <img src="images/logo.png" class="logo-corner" onclick="window.location.href='https://healthybite.xo.je/index.php'" style="cursor: pointer;">
        
        <div class="nav-buttons">
            <?php if(isset($_SESSION['user_id'])): ?>
                <a href="<?php echo ($_SESSION['user_type'] == 'admin') ? 'admin_page.php' : 'user_page.php'; ?>" class="login-btn">My Profile</a>
                <a href="logout.php" class="signup-btn" style="background-color: #d32f2f;">Logout</a>
            <?php else: ?>
                <a href="login.php" class="login-btn">Log in</a>
                <a href="signup.php" class="signup-btn">Sign up</a>
            <?php endif; ?>
        </div>
    </nav>

    <div class="hero-section">
        <h1>Welcome to HealthyBite 🥗</h1>
        <p>Your ultimate destination for discovering, sharing, and enjoying delicious healthy recipes. Start your healthy journey with us today!</p>
        
        <?php if(!isset($_SESSION['user_id'])): ?>
            <a href="signup.php" class="start-btn">Get Started Now</a>
        <?php else: ?>
            <a href="user_page.php" class="start-btn">Explore Recipes</a>
        <?php endif; ?>
    </div>

</body>
</html>