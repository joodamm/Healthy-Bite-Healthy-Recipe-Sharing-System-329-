<?php
session_start();
require_once 'db.php';

// Secure the page
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_type'])) {
    header("Location: login.php?error=login_required");
    exit();
}

if ($_SESSION['user_type'] !== 'user') {
    header("Location: login.php?error=not_user");
    exit();
}

$userId = $_SESSION['user_id']; 


$userSql = "SELECT id, firstName, lastName, emailAddress, photoFileName FROM user WHERE id = ?";
$stmt = $conn->prepare($userSql);
$stmt->bind_param("i", $userId);
$stmt->execute();
$userResult = $stmt->get_result();
$user = $userResult->fetch_assoc();
$stmt->close();

if (!$user) {
    header("Location: login.php?error=user_not_found");
    exit();
}

$fullName = $user['firstName'] . ' ' . $user['lastName'];
$email = $user['emailAddress'];
$photoFile = !empty($user['photoFileName']) ? 'images/' . $user['photoFileName'] : 'images/default_user.png';


$sqlTotalRecipes = "SELECT COUNT(*) AS total FROM recipe WHERE userID = ? AND is_deleted = 0";
$stmt = $conn->prepare($sqlTotalRecipes);
$stmt->bind_param("i", $userId);
$stmt->execute();
$totalRecipes = $stmt->get_result()->fetch_assoc()['total'] ?? 0;

$sqlTotalLikes = "SELECT COUNT(*) AS totalLikes FROM likes l JOIN recipe r ON l.recipeID = r.id WHERE r.userID = ? AND r.is_deleted = 0";
$stmt = $conn->prepare($sqlTotalLikes);
$stmt->bind_param("i", $userId);
$stmt->execute();
$totalLikes = $stmt->get_result()->fetch_assoc()['totalLikes'] ?? 0;


$categories = [];
$catSql = "SELECT id, categoryName FROM recipecategory ORDER BY categoryName";
$catResult = $conn->query($catSql);
while ($row = $catResult->fetch_assoc()) { $categories[] = $row; }


$favourites = [];
$favSql = "SELECT r.id, r.name FROM favourites f JOIN recipe r ON f.recipeID = r.id WHERE f.userID = ? AND r.is_deleted = 0";
$stmt = $conn->prepare($favSql);
$stmt->bind_param("i", $userId);
$stmt->execute();
$favResult = $stmt->get_result();
while ($row = $favResult->fetch_assoc()) { $favourites[] = $row; }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <title>User Page - Healthy Bite</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>

<header>
    <img src="images/logo.png" class="logo-corner" onclick="window.location.href='https://healthybite.xo.je/index.php'" style="cursor: pointer;">
    <a href="logout.php" class="btn btn-outline">Log out</a>
</header>

<main style="padding: 20px;">
    <div class="card">
        <div style="display: flex; align-items: center; gap: 20px;">
            <img src="<?php echo htmlspecialchars($photoFile); ?>" style="width: 80px; height: 80px; border-radius: 50%; object-fit: cover;">
            <div><h2 style="margin:0;">Welcome <span><?php echo htmlspecialchars($user['firstName']); ?></span>🌱</h2></div>
        </div>
        <hr style="border:0; border-top:1px solid #eee; margin: 20px 0;">
        <p><strong>Name:</strong> <?php echo htmlspecialchars($fullName); ?></p>
        <p><strong>Email:</strong> <?php echo htmlspecialchars($email); ?></p>
        <hr style="border:0; border-top:1px solid #eee; margin: 20px 0;">
        <h4><a href="myRecipe.php" style="color:var(--brand-green); text-decoration: none;">My Recipes →</a></h4>
        <p>Total Recipes: <?php echo $totalRecipes; ?> | Total Likes: <?php echo $totalLikes; ?></p>
    </div>

    <div class="card">
        <h3>All Available Recipes</h3>
        <div style="margin-bottom:15px;">
            <label>Filter by Category: </label>
            <select id="categoryFilter" style="padding:8px; border-radius:8px; border:1px solid #ddd;">
                <option value="all">All Categories</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['categoryName']); ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <table id="recipesTable" style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="text-align: left; background-color: #f9f9f9;">
                    <th style="padding: 12px;">Recipe Name</th>
                    <th style="padding: 12px;">Recipe Photo</th>
                    <th style="padding: 12px;">Creator</th>
                    <th style="padding: 12px;">Likes</th>
                </tr>
            </thead>
            <tbody>
                </tbody>
        </table>
        <div id="noRecipesMsg" style="display:none; padding: 20px; background-color: #fff3cd; color: #856404; border-radius: 8px; text-align: center;">
            No recipes found for this category! 🌱
        </div>
    </div>

    <div class="card">
        <h3 style="color: var(--brand-green);">Favourite Recipes ❤️</h3>
        <table id="favTable" style="width: 100%; border-collapse: collapse;">
            <tbody>
                <?php foreach ($favourites as $fav): ?>
                <tr id="fav-row-<?php echo $fav['id']; ?>">
                    <td style="padding: 12px; border-bottom: 1px solid #eee;">
                        <strong><?php echo htmlspecialchars($fav['name']); ?></strong>
                    </td>
                    <td style="padding: 12px; border-bottom: 1px solid #eee;">
                        <button class="remove-fav-btn" data-id="<?php echo $fav['id']; ?>" style="color: red; border:none; background:none; cursor:pointer;">Remove</button>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</main>

<script>
$(document).ready(function() {
    // AJAX Filter Function
    function loadRecipes(catId) {
        $.ajax({
            url: 'filter_recipes.php',
            type: 'GET',
            data: { category: catId },
            dataType: 'json',
            success: function(data) {
                var rows = '';
                if (data.length > 0) {
                    $('#recipesTable').show();
                    $('#noRecipesMsg').hide();
                    $.each(data, function(i, recipe) {
                        rows += `<tr>
                            <td style="padding: 12px; border-bottom: 1px solid #eee;">
                                <a href="view_recipe.php?id=${recipe.id}" style="color:green; font-weight:bold;">${recipe.name}</a>
                            </td>
                            <td style="padding: 12px; border-bottom: 1px solid #eee;">
                                <img src="images/${recipe.photoFileName}" style="width:80px; height:60px; border-radius:8px; object-fit:cover;">
                            </td>
                            <td style="padding: 12px; border-bottom: 1px solid #eee;">${recipe.firstName} ${recipe.lastName}</td>
                            <td style="padding: 12px; border-bottom: 1px solid #eee;">${recipe.likesCount}</td>
                        </tr>`;
                    });
                    $('#recipesTable tbody').html(rows);
                } else {
                    $('#recipesTable').hide();
                    $('#noRecipesMsg').show();
                }
            }
        });
    }

    // Trigger filter on change
    $('#categoryFilter').change(function() {
        loadRecipes($(this).val());
    });

   
    loadRecipes('all');

    //  AJAX Remove Favourite
    $(document).on('click', '.remove-fav-btn', function() {
        var recipeId = $(this).data('id');
        if(confirm('Are you sure?')) {
            $.ajax({
                url: 'remove_favourite_ajax.php', 
                type: 'POST',
                data: { id: recipeId },
                success: function(response) {
                    if(response == 'true') {
                        $('#fav-row-' + recipeId).fadeOut();
                    }
                }
            });
        }
    });
});
</script>
</body>
</html>