<?php

//  Start the session and enable error reporting for debugging
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

//  Connect to the database
require_once('db.php');

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize the inputs
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

     // Check if the user is blocked
    $checkBlocked = $conn->query("SELECT * FROM blockeduser WHERE emailAddress = '$email'");
    if ($checkBlocked->num_rows > 0) {
    echo "blocked"; 
    exit();
} 
    else {
        
    
   // Verify that the user exists in the database
    $sql = "SELECT * FROM user WHERE emailAddress = '$email'";
    $result = $conn->query($sql);

    if ($result && $user = $result->fetch_assoc()) {
        
        //  Validate the password (direct comparison since it's not hashed yet)
        if (password_verify($password ,$user['password'])) {
            
            //  Store the user data in the session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['first_name'] = $user['firstName'];
            
            // Trim any extra spaces from the user type 
            $userType = trim($user['userType']);
            $_SESSION['user_type'] = $userType; 

            //  Redirect based on the account type
          

echo ($userType == 'admin') ? 'admin_page.php' : 'user_page.php';
            exit();
        } else {
            echo "error";
            exit();
        }
    } else {
        echo "error";
        exit();
    }
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Login - Healthy Bite</title>
</head>
<body style="background-color: #f4f7f6;">

<header>
    <img src="images/logo.png" class="logo-corner" onclick="window.location.href='https://healthybite.xo.je/index.php'" style="cursor: pointer;">
</header>

<main>
    <div class="card" style="max-width: 400px; margin: 10vh auto; text-align: center; padding: 40px; border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); background: white;">
        
        <h2 style="color: var(--brand-green); margin-bottom: 20px;">Log in 🌱</h2>

        <form id="loginForm" action="login.php" method="POST">
            <?php if(!empty($error)): ?>
                <p style="color: #e74c3c; background: #fdeaea; padding: 10px; border-radius: 8px; font-size: 14px;"><?php echo $error; ?></p>
            <?php endif; ?>
            
            <div style="margin-bottom: 15px;">
                <input type="email" name="email" placeholder="Email Address" required 
                       style="width: 100%; padding: 15px; border-radius: 12px; border: 1px solid #ddd; box-sizing: border-box; font-size: 16px;">
            </div>

            <div style="margin-bottom: 20px;">
                <input type="password" name="password" placeholder="Password" required 
                       style="width: 100%; padding: 15px; border-radius: 12px; border: 1px solid #ddd; box-sizing: border-box; font-size: 16px;">
            </div>
            
            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 15px; background-color: var(--brand-green); color: white; border: none; border-radius: 12px; font-size: 18px; font-weight: bold; cursor: pointer; transition: background 0.3s;">
                LOGIN
            </button>
        </form>
        
        <div style="margin-top: 25px; font-size: 14px; color: #666;">
            Don't have an account? <a href="signup.php" style="color: var(--brand-green); font-weight: bold; text-decoration: none;">Sign Up</a>
        </div>
        
        <hr style="border: 0; border-top: 1px solid #eee; margin: 20px 0;">
        
        <a href="index.php" style="color: #999; text-decoration: none; font-size: 13px;">← Back to Home</a>
    </div>
</main>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    $('#loginForm').on('submit', function(e) {
        e.preventDefault(); 
        
        $.ajax({
            url: 'login.php',
            type: 'POST',
            data: $(this).serialize(),
            success: function(response) {
                
                var res = response.trim();
                
                if(res === 'admin_page.php' || res === 'user_page.php') {
                    window.location.href = res; 
                } else if(res === 'blocked') {
                    alert('Your account has been blocked. Please contact support.');
                } else {
                    alert('Incorrect email or password!');
                }
            }
        });
    });
});
</script>
</body>
</html>





