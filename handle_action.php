<?php
session_start();
include('db.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $reportId = $_POST['report_id'];
    $userId   = $_POST['user_id'];
    $action   = $_POST['action'];

    if ($action == 'block') {

        
        $stmt = $conn->prepare("SELECT * FROM user WHERE id = ?");
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $userData = $stmt->get_result()->fetch_assoc();

        if ($userData) {

            
            $recipePhotos = $conn->query("SELECT photoFileName FROM recipe WHERE userID = '$userId'");
            while ($row = $recipePhotos->fetch_assoc()) {
                if (!empty($row['photoFileName'])) {
                    $filePath = "images/" . $row['photoFileName'];
                    if (file_exists($filePath)) { @unlink($filePath); }
                }
            }

            
            $insertBlocked = $conn->prepare("INSERT INTO blockeduser (firstName, lastName, emailAddress) VALUES (?, ?, ?)");
            $insertBlocked->bind_param("sss", $userData['firstName'], $userData['lastName'], $userData['emailAddress']);
            $insertBlocked->execute();

            
            $conn->query("DELETE FROM recipe WHERE userID = '$userId'");
            $conn->query("DELETE FROM user WHERE id = '$userId'");
        }
    }

   
    $conn->query("DELETE FROM report WHERE id = '$reportId'");

    echo "true"; 
    exit();
}
?>