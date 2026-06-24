<?php
session_start();
require_once 'db.php';

if (isset($_POST['id']) && isset($_SESSION['user_id'])) {
    $recipeId = (int)$_POST['id'];
    $userId = (int)$_SESSION['user_id'];

    $sql = "DELETE FROM favourites WHERE userID = ? AND recipeID = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $userId, $recipeId);
    
    if ($stmt->execute()) {
        echo "true"; 
    } else {
        echo "false";
    }
    $stmt->close();
}
?>