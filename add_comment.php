<?php
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);

include 'db.php';

// Ensure the request method is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Invalid request.");
}

// Ensure the user is logged in
if (!isset($_SESSION['user_id'])) {
    die("You must be logged in to comment.");
}

$userId = (int)$_SESSION['user_id'];

// Ensure all required data is provided
if (!isset($_POST['recipe_id']) || !isset($_POST['new_comment'])) {
    die("Missing data.");
}

$recipeId = (int)$_POST['recipe_id'];
$comment_text = trim($_POST['new_comment']);

if ($comment_text === '') {
    die("Comment cannot be empty.");
}

// Protect against injection attacks
$comment_text = mysqli_real_escape_string($conn, $comment_text);

// Insert the comment
$stmt = $conn->prepare("INSERT INTO comment (recipeID, userID, comment) VALUES (?, ?, ?)");
$stmt->bind_param("iis", $recipeId, $userId, $comment_text);

if ($stmt->execute()) {
    header("Location: view_recipe.php?id=" . $recipeId."&success=1");
    exit();
} else {
    die("Database error: " . $conn->error);
}
