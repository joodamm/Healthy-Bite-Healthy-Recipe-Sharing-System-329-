<?php
session_start();
require 'db.php';

// Verify user login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$userID = $_SESSION['user_id'];

// Receive the data
$recipeID = intval($_POST['recipeID']);
$name = $_POST['name'];
$description = $_POST['description'];
$categoryID = intval($_POST['categoryID']);

// Fetch the old data
$old_stmt = $conn->prepare("SELECT photoFileName, videoFilePath FROM recipe WHERE id=?");
$old_stmt->bind_param("i", $recipeID);
$old_stmt->execute();
$old = $old_stmt->get_result()->fetch_assoc();

$photoName = $old['photoFileName'];
$videoPath = $old['videoFilePath'];

// Update the image if a new one was uploaded
if (!empty($_FILES['photo']['name'])) {
    $newPhoto = time() . "_" . basename($_FILES['photo']['name']);
    if (move_uploaded_file($_FILES['photo']['tmp_name'], "images/" . $newPhoto)) {
         // Delete the old files from the folder
        if (!empty($old['photoFileName']) && file_exists("images/" . $old['photoFileName'])) {
            unlink("images/" . $old['photoFileName']);
        }
        $photoName = $newPhoto;
    }
}

// Update the video 
if (!empty($_FILES['videoFile']['name'])) {
    $newVideo = "videos/" . time() . "_" . basename($_FILES['videoFile']['name']);
    if (move_uploaded_file($_FILES['videoFile']['tmp_name'], $newVideo)) {

        if (!empty($old['videoFilePath']) && file_exists($old['videoFilePath'])) {
            unlink($old['videoFilePath']);
        }
        $videoPath = $newVideo;
    }
} elseif (!empty($_POST['videoURL'])) {
    $videoPath = $_POST['videoURL'];
}

//  Update the main recipe data in a single query 
$stmt = $conn->prepare("UPDATE recipe SET name=?, description=?, categoryID=?, photoFileName=?, videoFilePath=? WHERE id=?");
$stmt->bind_param("ssissi", $name, $description, $categoryID, $photoName, $videoPath, $recipeID);
$stmt->execute();

//  Update the ingredients 
$conn->query("DELETE FROM ingredients WHERE recipeID=$recipeID");
$stmt_ing = $conn->prepare("INSERT INTO ingredients (recipeID, ingredientName, ingredientQuantity) VALUES (?, ?, ?)");
foreach ($_POST['ingredientName'] as $i => $ingName) {
    $qty = $_POST['ingredientQuantity'][$i];
    $stmt_ing->bind_param("iss", $recipeID, $ingName, $qty);
    $stmt_ing->execute();
}

//  Update the steps 
$conn->query("DELETE FROM instructions WHERE recipeID=$recipeID");
$stmt_step = $conn->prepare("INSERT INTO instructions (recipeID, step, stepOrder) VALUES (?, ?, ?)");
$order = 1;
foreach ($_POST['steps'] as $step) {
    $stmt_step->bind_param("isi", $recipeID, $step, $order);
    $stmt_step->execute();
    $order++;
}

// Redirect back to the recipes page
header("Location: myRecipe.php");
exit();
?>