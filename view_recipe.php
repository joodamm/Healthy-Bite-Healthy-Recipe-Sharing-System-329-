<?php
session_start();
include 'db.php';

if (!isset($_GET['id'])) { die("Error: Recipe ID is missing."); }
$recipe_id = (int)$_GET['id'];
$userId = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : 0;
$user_type = isset($_SESSION['user_type']) ? $_SESSION['user_type'] : 'user';


$stmt = $conn->prepare("
    SELECT recipe.*, user.firstName, user.lastName, user.photoFileName AS userPhoto,
           user.id AS creatorID, recipecategory.categoryName
    FROM recipe
    JOIN user ON recipe.userID = user.id
    JOIN recipecategory ON recipe.categoryID = recipecategory.id
    WHERE recipe.id = ?
");
$stmt->bind_param("i", $recipe_id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows == 0) { die("Recipe not found."); }
$recipe = $result->fetch_assoc();
$creatorId = (int)$recipe['creatorID'];


$ingredients = $conn->query("SELECT * FROM ingredients WHERE recipeID = $recipe_id");
$instructions = $conn->query("SELECT * FROM instructions WHERE recipeID = $recipe_id ORDER BY stepOrder ASC");
$likesCountQuery = $conn->query("SELECT COUNT(*) AS total FROM likes WHERE recipeID = $recipe_id");
$likesCount = $likesCountQuery->fetch_assoc()['total'];
$comments = $conn->query("SELECT comment.*, user.firstName, user.photoFileName FROM comment JOIN user ON comment.userID = user.id WHERE comment.recipeID = $recipe_id ORDER BY id DESC");


$isLiked = false; $isFavourited = false; $isReported = false;
if ($userId > 0) {
    $isLiked = ($conn->query("SELECT * FROM likes WHERE userID = $userId AND recipeID = $recipe_id")->num_rows > 0);
    $isFavourited = ($conn->query("SELECT * FROM favourites WHERE userID = $userId AND recipeID = $recipe_id")->num_rows > 0);
    $isReported = ($conn->query("SELECT * FROM report WHERE userID = $userId AND recipeID = $recipe_id")->num_rows > 0);
}
$showActions = ($userId > 0 && $userId !== $creatorId && $user_type !== 'admin');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($recipe['name']); ?> - Healthy Bite</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        .recipe-actions { display: flex; gap: 10px; margin-top: 20px; }
   
        .disabled-btn { opacity: 0.5; cursor: not-allowed; pointer-events: none; background-color: #ccc !important; color: #666 !important; border: 1px solid #999 !important; }
        .active-btn { background-color: #27ae60 !important; color: white !important; }
         
    
        .success-box {
            padding: 15px; 
            margin-bottom: 20px; 
            background-color: #d4edda; 
            color: #155724; 
            border: 1px solid #c3e6cb; 
            border-radius: 8px; 
            text-align: center;
            font-weight: bold;
        }
    </style>
</head>
<body>
<header>
    <img src="images/logo.png" class="logo-corner" onclick="window.location.href='https://healthybite.xo.je/index.php'" style="cursor: pointer;">
    <a href="logout.php" class="btn btn-outline">Log out</a>
</header>

<main style="max-width: 1000px; margin: auto; padding: 20px;">

    <?php
    $dynamicBackUrl = 'index.php'; 
    if ($user_type === 'admin') { $dynamicBackUrl = 'admin_page.php'; }
    elseif ($userId > 0) { $dynamicBackUrl = 'user_page.php'; }
    ?>
    <a href="<?php echo $dynamicBackUrl; ?>" style="color: green; font-weight: bold; text-decoration: none; display: block; margin-bottom: 20px;">← Back</a>

    <?php if (isset($_GET['success'])): ?>
        <div id="msgSuccess" class="success-box">
            Action performed successfully! ✅
        </div>
        <script>
           
            setTimeout(function(){
                var msg = document.getElementById('msgSuccess');
                if(msg) msg.style.display = 'none';
            }, 3000);
        </script>
    <?php endif; ?>

    <div class="card">
        <h1><?php echo htmlspecialchars($recipe['name']); ?></h1>
        <img src="images/<?php echo htmlspecialchars($recipe['photoFileName']); ?>" style="width:100%; border-radius:10px; margin-bottom: 20px;">

        <p><strong>Category:</strong> <?php echo htmlspecialchars($recipe['categoryName']); ?></p>
        <p><strong>Description:</strong> <?php echo htmlspecialchars($recipe['description']); ?></p>

        <div style="display:flex; align-items:center; gap:10px; margin-bottom: 20px;">
            <?php 
            $userImg = (!empty($recipe['userPhoto']) && file_exists('images/' . $recipe['userPhoto'])) ? 'images/' . $recipe['userPhoto'] : 'images/default_user.png';
            ?>
            <img src="<?php echo $userImg; ?>" style="width:40px; height:40px; border-radius:50%; object-fit: cover; border: 1px solid #ddd;">
            <span>Created by: <strong><?php echo htmlspecialchars($recipe['firstName'] . " " . $recipe['lastName']); ?></strong></span>
        </div>

        <?php if ($showActions): ?>
        <div class="recipe-actions">
            <button id="favBtn" class="btn btn-outline <?php echo $isFavourited ? 'disabled-btn' : ''; ?>">
                <?php echo $isFavourited ? '❤️ In Favourites' : '❤️ Favourite'; ?>
            </button>
            <button id="likeBtn" class="btn btn-primary <?php echo $isLiked ? 'disabled-btn' : ''; ?>">
                <?php echo $isLiked ? '👍️ Liked' : '👍 Like'; ?>
            </button>
            <button id="reportBtn" class="btn btn-outline <?php echo $isReported ? 'disabled-btn' : ''; ?>">
                <?php echo $isReported ? '🚩 Reported' : '🚩 Report'; ?>
            </button>
        </div>
        <?php endif; ?>

        <h3 style="margin-top: 30px;">Ingredients</h3>
        <ul>
            <?php while($ing = $ingredients->fetch_assoc()): ?>
                <li><?php echo htmlspecialchars($ing['ingredientQuantity'] . " " . $ing['ingredientName']); ?></li>
            <?php endwhile; ?>
        </ul>

        <h3>Instructions</h3>
        <ol>
            <?php while($step = $instructions->fetch_assoc()): ?>
                <li><?php echo htmlspecialchars($step['step']); ?></li>
            <?php endwhile; ?>
        </ol>

        <?php if (!empty($recipe['videoFilePath'])): ?>
            <h3 style="margin-top: 30px;">Recipe Video</h3>
            <a href="videos/<?php echo htmlspecialchars($recipe['videoFilePath']); ?>" target="_blank" style="color: #27ae60; font-weight: bold; text-decoration: underline;">Watch Video 🎥</a>
        <?php endif; ?>
    </div>

    <div class="card" style="margin-top:20px;">
        <h3>Comments (<?php echo $comments->num_rows; ?>)</h3>
        <?php while($c = $comments->fetch_assoc()): ?>
            <div style="background:#f9f9f9; padding:15px; border-radius:8px; margin-bottom:10px; border: 1px solid #eee;">
                <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 5px;">
                    <?php $cImg = (!empty($c['photoFileName']) && file_exists('images/' . $c['photoFileName'])) ? 'images/' . $c['photoFileName'] : 'images/default_user.png'; ?>
                    <img src="<?php echo $cImg; ?>" style="width:25px; height:25px; border-radius:50%; object-fit: cover;">
                    <strong><?php echo htmlspecialchars($c['firstName']); ?></strong>
                </div>
                <p style="margin: 0; padding-left: 33px;"><?php echo htmlspecialchars($c['comment']); ?></p>
            </div>
        <?php endwhile; ?>

        <?php if ($userId > 0): ?>
        <div style="margin-top: 25px;">
            <form id="commentForm" action="add_comment.php" method="post" onsubmit="return validateComment()">
                <input type="hidden" name="recipe_id" value="<?php echo $recipe_id; ?>">
                <textarea id="commentText" name="new_comment" placeholder="Add a comment..." style="width:100%; height:100px; padding: 10px; border-radius: 8px; border: 1px solid #ccc; box-sizing: border-box;"></textarea>
                <button type="submit" class="btn btn-primary" style="margin-top: 10px;">Post Comment</button>
            </form>
        </div>
        <?php endif; ?>
    </div>
</main>

<script>
$(document).ready(function() {
    var recipeId = <?php echo $recipe_id; ?>;

    $('#favBtn').click(function() {
        $.post('favourite_action.php', { id: recipeId }, function(data) {
            if(data.trim() == 'true') {
                $('#favBtn').addClass('disabled-btn').text('❤️ In Favourites');
            }
        });
    });

    $('#likeBtn').click(function() {
        $.post('like_action.php', { id: recipeId }, function(data) {
            if(data.trim() == 'true') {
                $('#likeBtn').addClass('disabled-btn').text('👍️ Liked');
            }
        });
    });

    $('#reportBtn').click(function() {
        let reason = prompt("Please enter the reason for reporting:");
        if (reason !== null) { 
            if (reason.trim() !== "") {
                $.post('report_action.php', { id: recipeId, reason: reason }, function(data) {
                    if(data.trim() == 'true') {
                        $('#reportBtn').addClass('disabled-btn').text('🚩 Reported');
                    }
                });
            } else {
                alert("Report reason is required! 🌱");
            }
        }
    });
});

function validateComment() {
    let comment = document.getElementById('commentText').value;
    if (comment.trim() === "") {
        alert("Please write a comment first! 🌱");
        return false;
    }
    return true;
}
</script>
</body>
</html>