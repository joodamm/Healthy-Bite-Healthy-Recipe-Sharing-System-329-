<?php
session_start();
require("db.php");

$fname = trim($_POST['firstName']);
$lname = trim($_POST['lastName']);
$email = trim($_POST['emailAddress']);
$password = $_POST['password'];

// Check if email already exists
$checkUser = $conn->prepare("SELECT id FROM user WHERE emailAddress=?");
$checkUser->bind_param("s", $email);
$checkUser->execute();
$resultUser = $checkUser->get_result();

// Check if blocked
$checkBlocked = $conn->prepare("SELECT id FROM blockeduser WHERE emailAddress=?");
$checkBlocked->bind_param("s", $email);
$checkBlocked->execute();
$resultBlocked = $checkBlocked->get_result();

if($resultUser->num_rows > 0){
    header("Location: signup.php?error=This email is already registered.");
    exit();
}

if($resultBlocked->num_rows > 0){
    header("Location: signup.php?error=This account has been blocked by the admin.");
    exit();
}

// Default image
$photoFileName = "default_user.png";

// Hash password
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// Insert user first
$insert = $conn->prepare("
    INSERT INTO user (userType, firstName, lastName, emailAddress, password, photoFileName)
    VALUES ('user', ?, ?, ?, ?, ?)
");

$insert->bind_param("sssss", $fname, $lname, $email, $hashedPassword, $photoFileName);

if($insert->execute()){

    $userID = $insert->insert_id;

    // Upload photo after getting user ID
    if(isset($_FILES['photo']) && $_FILES['photo']['error'] == 0 && $_FILES['photo']['size'] > 0){

        $ext = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);

        $photoFileName = "user_" . $userID . "." . $ext;

        move_uploaded_file($_FILES['photo']['tmp_name'], "images/" . $photoFileName);

        // Update photo name in database
        $update = $conn->prepare("UPDATE user SET photoFileName=? WHERE id=?");
        $update->bind_param("si", $photoFileName, $userID);
        $update->execute();
    }

    $_SESSION['user_id'] = $userID;
    $_SESSION['user_type'] = "user";

    header("Location: user_page.php");
    exit();

} else {

    header("Location: signup.php?error=Registration failed, please try again.");
    exit();
}
?>