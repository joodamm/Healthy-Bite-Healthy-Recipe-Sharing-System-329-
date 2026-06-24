<?php
session_start();
require 'db.php';

//  Verify user login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$userID = $_SESSION['user_id'];

//  Receive form data
$name = $_POST['name'];
$description = $_POST['description'];
$categoryID = intval($_POST['categoryID']);
$ingredientNames = $_POST['ingredientName'];
$ingredientQuantities = $_POST['ingredientQuantity'];
$steps = $_POST['steps'];

// Determine the video source
$videoFinalPath = null;

if (!empty($_FILES['videoFile']['name'])) {

    $videoExt = pathinfo($_FILES['videoFile']['name'], PATHINFO_EXTENSION);

    // temporary name
    $videoFinalPath = "videos/temp_" . time() . "." . $videoExt;

    move_uploaded_file($_FILES['videoFile']['tmp_name'], $videoFinalPath);

} elseif (!empty($_POST['videoURL'])) {

    $videoFinalPath = $_POST['videoURL'];
}

// temporary image name
$photoName = "default_recipe.png";

if (!empty($_FILES['photo']['name'])) {

    $photoExt = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);

    $photoName = "temp_" . time() . "." . $photoExt;

    move_uploaded_file($_FILES['photo']['tmp_name'], "images/" . $photoName);
}

//  Insert recipe first
$sql = "INSERT INTO recipe 
(name, description, categoryID, userID, photoFileName, videoFilePath, is_deleted)
VALUES (?, ?, ?, ?, ?, ?, 0)";

$stmt = $conn->prepare($sql);

$stmt->bind_param(
    "ssiiss",
    $name,
    $description,
    $categoryID,
    $userID,
    $photoName,
    $videoFinalPath
);

$stmt->execute();

$recipeID = $stmt->insert_id;

//  Rename image using recipe ID
if (!empty($_FILES['photo']['name'])) {

    $photoExt = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);

    $newPhotoName = "recipe_" . $recipeID . "." . $photoExt;

    rename("images/" . $photoName, "images/" . $newPhotoName);

    // update database
    $updatePhoto = $conn->prepare(
        "UPDATE recipe SET photoFileName=? WHERE id=?"
    );

    $updatePhoto->bind_param("si", $newPhotoName, $recipeID);

    $updatePhoto->execute();
}

//  Rename uploaded video using recipe ID
if (!empty($_FILES['videoFile']['name'])) {

    $videoExt = pathinfo($_FILES['videoFile']['name'], PATHINFO_EXTENSION);

    $newVideoName = "videos/recipe_" . $recipeID . "." . $videoExt;

    rename($videoFinalPath, $newVideoName);

    // update database
    $updateVideo = $conn->prepare(
        "UPDATE recipe SET videoFilePath=? WHERE id=?"
    );

    $updateVideo->bind_param("si", $newVideoName, $recipeID);

    $updateVideo->execute();
}

//  Insert ingredients
$stmt_ing = $conn->prepare(
    "INSERT INTO ingredients 
    (recipeID, ingredientName, ingredientQuantity) 
    VALUES (?, ?, ?)"
);

foreach ($ingredientNames as $i => $ingName) {

    $qty = $ingredientQuantities[$i];

    $stmt_ing->bind_param("iss", $recipeID, $ingName, $qty);

    $stmt_ing->execute();
}

//  Insert steps
$stmt_step = $conn->prepare(
    "INSERT INTO instructions 
    (recipeID, step, stepOrder) 
    VALUES (?, ?, ?)"
);

$order = 1;

foreach ($steps as $stepText) {

    $stmt_step->bind_param("isi", $recipeID, $stepText, $order);

    $stmt_step->execute();

    $order++;
}

//  Redirect
header("Location: myRecipe.php");
exit();
?>