<?php
session_start();
require 'db.php';

// Verify user login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$userID = $_SESSION['user_id'];

// Ensure the recipe ID exists
if (!isset($_GET['id'])) {
    die("Recipe ID is missing.");
}

$recipeID = intval($_GET['id']);

// Fetch the recipe data
$recipe = $conn->query("SELECT * FROM recipe WHERE id=$recipeID")->fetch_assoc();

// Fetch the ingredients
$ingredients = $conn->query("SELECT * FROM ingredients WHERE recipeID=$recipeID");

// Fetch the steps
$steps = $conn->query("SELECT * FROM instructions WHERE recipeID=$recipeID ORDER BY stepOrder");

// Fetch the categories
$categories = $conn->query("SELECT * FROM recipecategory");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Recipe</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <img src="images/logo.png" class="logo-corner" onclick="window.location.href='https://healthybite.xo.je/index.php'" style="cursor: pointer;">
    <a href="logout.php" class="btn btn-outline">Log out</a>
</header>

<main class="container" style="padding: 20px;">

    <div style="margin: 0 0 20px 140px;">
        <a href="user_page.php" style="color: var(--brand-green); text-decoration:none; font-weight:bold;">
            ← Back to my profile
        </a>
        <a href="myRecipe.php" style="color: var(--brand-green); text-decoration:none; font-weight:bold;">
            ← Back to my Recipe 
        </a>
    </div>

    <div class="card form-wrapper">

        <h2>Edit Recipe</h2>

     
        <form action="updateRecipe_action.php" method="post" enctype="multipart/form-data">

          
            <input type="hidden" name="recipeID" value="<?php echo $recipeID; ?>">

            <label>Recipe Name:</label>
            <input type="text" name="name" value="<?php echo $recipe['name']; ?>" required>

            <label>Category:</label>
            <select name="categoryID" required>
                <?php while ($cat = $categories->fetch_assoc()): ?>
                    <option value="<?php echo $cat['id']; ?>"
                        <?php if ($cat['id'] == $recipe['categoryID']) echo 'selected'; ?>>
                        <?php echo $cat['categoryName']; ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <label>Description:</label>
            <textarea name="description" required><?php echo $recipe['description']; ?></textarea>

            <label>Current Photo:</label><br>
            <img src="images/<?php echo $recipe['photoFileName']; ?>" width="150" style="border-radius:10px;">
            <br>

            <label>Upload New Photo:</label>
            <input type="file" name="photo">

            <h3>Ingredients</h3>
            <div id="ingredients">
                <?php while ($ing = $ingredients->fetch_assoc()): ?>
                    <div class="ingredient-box">
                        <input type="text" name="ingredientName[]" value="<?php echo $ing['ingredientName']; ?>" required>
                        <input type="text" name="ingredientQuantity[]" value="<?php echo $ing['ingredientQuantity']; ?>" required>
                    </div>
                <?php endwhile; ?>
            </div>

            <button type="button" class="btn btn-outline add-btn" onclick="addIngredient()">+ Add Ingredient</button>

            <h3>Instructions</h3>
            <div id="steps">
                <?php while ($step = $steps->fetch_assoc()): ?>
                    <div class="step-box">
                        <textarea name="steps[]" required><?php echo $step['step']; ?></textarea>
                    </div>
                <?php endwhile; ?>
            </div>

            <button type="button" class="btn btn-outline add-btn" onclick="addStep()">+ Add Step</button>

            <label>Current Video:</label>
            <?php if ($recipe['videoFilePath']): ?>
                <a href="<?php echo $recipe['videoFilePath']; ?>" target="_blank">View Video</a>
            <?php else: ?>
                <p>No video uploaded</p>
            <?php endif; ?>

            <label>Upload New Video or URL:</label>
            <input type="file" name="videoFile">
            <input type="url" name="videoURL" placeholder="Video URL">

            <button class="btn btn-primary submit-btn" type="submit">Update Recipe</button>
        </form>
    </div>

    <script>
        function addIngredient() {
            const container = document.getElementById("ingredients");
            const newDiv = document.createElement("div");
            newDiv.className = "ingredient-box";
            newDiv.innerHTML = `
                <input type="text" name="ingredientName[]" placeholder="Name" required>
                <input type="text" name="ingredientQuantity[]" placeholder="Quantity" required>
            `;
            container.appendChild(newDiv);
        }

        function addStep() {
            const container = document.getElementById("steps");
            const newDiv = document.createElement("div");
            newDiv.className = "step-box";
            newDiv.innerHTML = `
                <textarea name="steps[]" required></textarea>
            `;
            container.appendChild(newDiv);
        }
    </script>

</main>
</body>
</html>
