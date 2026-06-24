<?php
session_start();
require 'db.php';

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    echo "false";
    exit();
}

// Ensure recipe ID is sent via POST (AJAX)
if (!isset($_POST['id']) || empty($_POST['id'])) {
    echo "false";
    exit();
}

$recipeID = (int)$_POST['id'];
$userID = $_SESSION['user_id'];

// Retrieve image & video filenames
$sql_files = "SELECT photoFileName, videoFilePath FROM recipe WHERE id = ? AND userID = ?";
$stmt_files = $conn->prepare($sql_files);
$stmt_files->bind_param("ii", $recipeID, $userID);
$stmt_files->execute();
$result_files = $stmt_files->get_result();
$recipe_data = $result_files->fetch_assoc();

if (!$recipe_data) {
    echo "false";
    exit();
}

// Delete related data manually
$tables = ['ingredients', 'instructions', 'comment', 'likes', 'favourites', 'report'];
foreach ($tables as $table) {
    $delete_stmt = $conn->prepare("DELETE FROM $table WHERE recipeID = ?");
    $delete_stmt->bind_param("i", $recipeID);
    $delete_stmt->execute();
}

//  Delete recipe record
$sql_delete_recipe = "DELETE FROM recipe WHERE id = ?";
$stmt_recipe = $conn->prepare($sql_delete_recipe);
$stmt_recipe->bind_param("i", $recipeID);

if ($stmt_recipe->execute()) {

    //  Delete image file
    if (!empty($recipe_data['photoFileName'])) {
        $photoPath = "images/" . $recipe_data['photoFileName'];
        if (file_exists($photoPath)) {
            unlink($photoPath);
        }
    }

    //  Delete video file
    if (!empty($recipe_data['videoFilePath'])) {
        $videoPath = "videos/" . $recipe_data['videoFilePath'];
        if (file_exists($videoPath)) {
            unlink($videoPath);
        }
    }

    //  Return success for AJAX
    echo "true";
    exit();

} else {
    echo "false";
    exit();
}
?>
