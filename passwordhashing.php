<?php

$servername = "localhost:8889";
$username = "root";
$password = "root";
$dbname = "healthybite_db";

$conn = new mysqli($servername, $username, $password, $dbname);


if ($conn->connect_error) {
    die("error: " . $conn->connect_error);
}

$sql = "SELECT id, password FROM user";
$result = $conn->query($sql);

if ($result->num_rows > 0) {

    while ($row = $result->fetch_assoc()) {
        $id = $row['id'];
        $pass = $row['password'];

        
        if (strlen($pass) < 20 || substr($pass, 0, 4) !== '$2y$') {

            $hashed = password_hash($pass, PASSWORD_DEFAULT);

            $update = $conn->prepare("UPDATE user SET password = ? WHERE id = ?");
            $update->bind_param("si", $hashed, $id);
            $update->execute();

            echo "User password encrypted successfully for ID: $id<br>";
        } else {
            echo "Password for user ID: $id is already encrypted — skipped<br>";
        }
    }

} else {
    echo "No users found.";
}

$conn->close();

echo "<br><br>✔️ Operation completed successfully";
?>
