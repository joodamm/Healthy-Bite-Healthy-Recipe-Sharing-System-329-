<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$cat_sql = "SELECT * FROM recipecategory";
$cat_result = $conn->query($cat_sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Recipe</title>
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

    <h2>Add New Recipe</h2>

    <form action="addRecipe_action.php" method="post" enctype="multipart/form-data">

        <label>Recipe Name:</label>
        <input type="text" name="name" required>

        <label>Category:</label>
        <select name="categoryID" required>
            <option value="">Select Category</option>

            <?php while ($cat = $cat_result->fetch_assoc()): ?>
                <option value="<?php echo $cat['id']; ?>">
                    <?php echo $cat['categoryName']; ?>
                </option>
            <?php endwhile; ?>
        </select>

        <label>Description:</label>
        <textarea name="description" required></textarea>

        <label>Upload Recipe Photo:</label>
        <input type="file" name="photo" accept="image/*" required>

        <h3>Ingredients</h3>
        <div id="ingredients">
            <div class="ingredient-box">
                <input type="text" name="ingredientName[]" placeholder="Name" required>
                <input type="text" name="ingredientQuantity[]" placeholder="Quantity" required>
            </div>
        </div>

        <button type="button" class="btn btn-outline add-btn" onclick="addIngredient()">+ Add Ingredient</button>

        <h3>Instructions</h3>
        <div id="steps">
            <div class="step-box">
                <textarea name="steps[]" required></textarea>
            </div>
        </div>

        <button type="button" class="btn btn-outline add-btn" onclick="addStep()">+ Add Step</button>

        <label>Upload Video or URL (Optional):</label>
        <input type="file" name="videoFile" accept="video/*">
        <input type="url" name="videoURL" placeholder="Video URL">

        <button class="btn btn-primary submit-btn" type="submit">Add Recipe</button>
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