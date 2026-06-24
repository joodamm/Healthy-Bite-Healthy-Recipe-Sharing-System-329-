<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    echo "false";
    exit();
}

if (isset($_POST['id'])) {
    $recipeID = intval($_POST['id']);
    $userID = $_SESSION['user_id'];

    $check = $conn->query("SELECT * FROM favourites WHERE userID=$userID AND recipeID=$recipeID");
    
    if ($check && $check->num_rows == 0) {
        if ($conn->query("INSERT INTO favourites (userID, recipeID) VALUES ($userID, $recipeID)")) {
            echo "true"; 
            exit();
        }
    } else {
        echo "true";
        exit();
    }
}

echo "false";
exit();
?>