<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <title>Sign Up - Healthy Bite</title>
</head>
<body>

<header>
   <img src="images/logo.png" class="logo-corner" onclick="window.location.href='https://healthybite.xo.je/index.php'" style="cursor: pointer;">
    <a href="login.php" class="btn btn-outline">Log in</a>
</header>

<main>
    <div class="card" style="max-width: 450px; text-align: center;">
        <img src="images/logo.png" style="width: 120px; margin-bottom: 15px;">
        <h2 style="color: var(--brand-green);">Create Account</h2>

        <?php
        if(isset($_GET['error'])){
            echo "<p style='color:red; font-size:14px;'>".$_GET['error']."</p>";
        }
        ?>

        <form action="signup_process.php" method="post" enctype="multipart/form-data">
            <input type="text" name="firstName" placeholder="First Name" required
                   style="width:90%; padding:14px; margin:10px 0; border-radius:10px; border:1px solid #ddd;">

            <input type="text" name="lastName" placeholder="Last Name" required
                   style="width:90%; padding:14px; margin:10px 0; border-radius:10px; border:1px solid #ddd;">

            <input type="email" name="emailAddress" placeholder="Email Address" required
                   style="width:90%; padding:14px; margin:10px 0; border-radius:10px; border:1px solid #ddd;">

            <input type="password" name="password" placeholder="Password" required
                   style="width:90%; padding:14px; margin:10px 0; border-radius:10px; border:1px solid #ddd;">

            <label>Upload Profile Photo:</label>
            <input type="file" name="photo" accept="image/*">

            <br><br>
            <button class="btn btn-primary" style="width:100%;">Sign Up</button>
            <br><br>
            <a href="index.php" style="color: #999; text-decoration: none; font-size: 14px;">← Back to Home</a>
        </form>
    </div>
</main>

</body>
</html>