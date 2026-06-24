<?php
//  Start the current session 
session_start();

//  Clear all stored session data
session_unset();

//  Destroy the session completely for security
session_destroy();

// Redirect the user to the login page
header("Location: login.php");
exit();
?>