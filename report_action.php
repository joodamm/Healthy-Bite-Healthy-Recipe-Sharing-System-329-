<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    echo "false";
    exit();
}

if (!isset($_POST['id']) || !isset($_POST['reason'])) {
    echo "false";
    exit();
}

$userId = (int)$_SESSION['user_id'];
$recipeId = (int)$_POST['id'];
$reason = trim($_POST['reason']);

if ($reason === '') {
    echo "false";
    exit();
}

$reason = mysqli_real_escape_string($conn, $reason);

$check = $conn->query("SELECT * FROM report WHERE userID = $userId AND recipeID = $recipeId");

if ($check && $check->num_rows > 0) {
    echo "true";
    exit();
}

$sql = "INSERT INTO report (userID, recipeID, reportReason) VALUES ($userId, $recipeId, '$reason')";

if ($conn->query($sql)) {
    echo "true"; 
    exit();
} else {
    echo "false";
}
?>