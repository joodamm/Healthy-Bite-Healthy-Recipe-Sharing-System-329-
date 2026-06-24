<?php
session_start();
require 'db.php';


if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$userID = $_SESSION['user_id'];

$sql = "SELECT * FROM recipe WHERE userID = ? AND is_deleted = 0";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $userID);
$stmt->execute();
$recipes = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Recipes - Healthy Bite</title>
    <link rel="stylesheet" href="style.css">
    <style>
        table td, table th { vertical-align: middle; padding: 12px; border-bottom: 1px solid #eee; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; background: white; }
        table th { background-color: #f9f9f9; text-align: left; color: var(--brand-green); }
        .recipe-link { text-decoration: none; color: inherit; display: block; }
        .recipe-link:hover strong { color: var(--brand-green); }
    </style>
</head>
<body>

<header>
    <img src="images/logo.png" class="logo-corner" onclick="window.location.href='https://healthybite.xo.je/index.php'" style="cursor: pointer;">
    <a href="logout.php" class="btn btn-outline">Log out</a>
</header>

<main class="container" style="padding: 20px;">

   <div style="margin: 0 0 20px 0;">
        <a href="user_page.php" style="color: var(--brand-green); text-decoration:none; font-weight:bold;">
            ← Back to my profile
        </a>
    </div>

    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <h2 style="color: var(--brand-green);">My Recipes 🌱</h2>
            <a href="addRecipe.php" class="btn btn-primary">Add New Recipe</a>
        </div>

        <?php if ($recipes->num_rows == 0): ?>
            <p style="margin-top:30px; text-align: center; color: #666;">You have not added any recipes yet.</p>
        <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Recipe</th>
                    <th>Ingredients</th>
                    <th>Instructions</th>
                    <th>Video</th>
                    <th>Likes</th>
                    <th>Edit</th>
                    <th>Delete</th>
                </tr>
            </thead>
            <tbody>
            <?php while ($row = $recipes->fetch_assoc()): ?>
                <?php
                    $recipeID = $row['id'];

                    
                    $ing_sql = "SELECT ingredientName, ingredientQuantity FROM ingredients WHERE recipeID = ?";
                    $ing_stmt = $conn->prepare($ing_sql);
                    $ing_stmt->bind_param("i", $recipeID);
                    $ing_stmt->execute();
                    $ingredients = $ing_stmt->get_result();

                   
                    $ins_sql = "SELECT step FROM instructions WHERE recipeID = ? ORDER BY stepOrder ASC";
                    $ins_stmt = $conn->prepare($ins_sql);
                    $ins_stmt->bind_param("i", $recipeID);
                    $ins_stmt->execute();
                    $instructions = $ins_stmt->get_result();

                    
                    $like_sql = "SELECT COUNT(*) AS totalLikes FROM likes WHERE recipeID = ?";
                    $like_stmt = $conn->prepare($like_sql);
                    $like_stmt->bind_param("i", $recipeID);
                    $like_stmt->execute();
                    $likes = $like_stmt->get_result()->fetch_assoc()['totalLikes'];
                ?>
                <tr>
                    <td>
                        <a href="view_recipe.php?id=<?php echo $recipeID; ?>" class="recipe-link">
                            <strong style="display: block; margin-bottom: 5px;"><?php echo htmlspecialchars($row['name']); ?></strong>
                            <img src="images/<?php echo trim(htmlspecialchars($row['photoFileName'])); ?>" 
                                 width="100" style="border-radius:10px; object-fit: cover; height: 70px; display: block;">
                        </a>
                    </td>

                    <td>
                        <ul style="padding-left: 15px; font-size: 13px; margin: 0;">
                            <?php while ($ing = $ingredients->fetch_assoc()): ?>
                                <li><?php echo htmlspecialchars($ing['ingredientQuantity'] . " - " . $ing['ingredientName']); ?></li>
                            <?php endwhile; ?>
                        </ul>
                    </td>

                    <td>
                        <ol style="padding-left: 15px; font-size: 13px; margin: 0;">
                            <?php while ($ins = $instructions->fetch_assoc()): ?>
                                <li><?php echo htmlspecialchars($ins['step']); ?></li>
                            <?php endwhile; ?>
                        </ol>
                    </td>

                    <td>
    <?php if (!empty($row['videoFilePath'])): ?>
        <?php 
            $video = $row['videoFilePath'];
            $isURL = filter_var($video, FILTER_VALIDATE_URL);
        ?>

        <?php if ($isURL): ?>
            <a href="<?php echo htmlspecialchars($video); ?>" target="_blank" style="color: var(--brand-green); font-size: 13px; font-weight: bold;">🎥 Watch</a>
        <?php else: ?>
            <a href="videos/<?php echo htmlspecialchars($video); ?>" target="_blank" style="color: var(--brand-green); font-size: 13px; font-weight: bold;">🎥 Watch</a>
        <?php endif; ?>

    <?php else: ?>
        <span style="color: #ccc; font-size: 13px;">No video</span>
    <?php endif; ?>
</td>


                    <td style="font-weight: bold; text-align: center;"><?php echo $likes; ?></td>

                    <td>
                        <a href="editRecipe.php?id=<?php echo $recipeID; ?>" class="btn btn-outline" style="padding: 5px 10px; font-size: 12px;">Edit</a>
                    </td>

                    <td> 
                        <button 
                               class="btn btn-outline delete-btn" 
                                   data-id="<?php echo $recipeID; ?>"
                                     style="padding: 5px 10px; font-size: 12px; color: #e74c3c; border-color: #e74c3c;">
                                     Delete
                        </button>

                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</main>
    <!-- AJAX -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).on("click", ".delete-btn", function(e){
    e.preventDefault();

    let recipeID = $(this).data("id");
    let row = $(this).closest("tr");

    if(!confirm("Are you sure you want to delete this recipe?")) return;

    $.ajax({
        url: "deleteRecipe.php",
        type: "POST",
        data: { id: recipeID },
        success: function(response){
            if(response.trim() === "true"){

                row.fadeOut(300, function(){
                    $(this).remove();

                   
                    if ($("tbody tr").length === 0) {
                        $("table").remove();
                        $(".card").append(`
                            <p style="margin-top:30px; text-align: center; color: #666;">
                                You have not added any recipes yet.
                            </p>
                        `);
                    }
                });

            } else {
                alert("Failed to delete recipe.");
            }
        }
    });
});
</script>


</body>
</html>