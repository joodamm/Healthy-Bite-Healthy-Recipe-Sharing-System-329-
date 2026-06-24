<?php
require_once 'db.php';

$categoryID = isset($_GET['category']) ? $_GET['category'] : 'all';

if ($categoryID === 'all') {
    $sql = "SELECT r.id, r.name, r.photoFileName, u.firstName, u.lastName, COUNT(l.userID) AS likesCount 
            FROM recipe r 
            JOIN user u ON r.userID = u.id 
            LEFT JOIN likes l ON r.id = l.recipeID 
            WHERE r.is_deleted = 0 
            GROUP BY r.id ORDER BY r.id DESC";
    $stmt = $conn->prepare($sql);
} else {
    $sql = "SELECT r.id, r.name, r.photoFileName, u.firstName, u.lastName, COUNT(l.userID) AS likesCount 
            FROM recipe r 
            JOIN user u ON r.userID = u.id 
            LEFT JOIN likes l ON r.id = l.recipeID 
            WHERE r.categoryID = ? AND r.is_deleted = 0 
            GROUP BY r.id ORDER BY r.id DESC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $categoryID);
}

$stmt->execute();
$result = $stmt->get_result();
$recipes = [];

while ($row = $result->fetch_assoc()) {
    $recipes[] = $row;
}


header('Content-Type: application/json');
echo json_encode($recipes);
?>