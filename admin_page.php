<?php
session_start();
include('db.php');


if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] != 'admin') {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <title>Admin Dashboard - Healthy Bite</title>
    <style>
        
        table { width: 100%; border-collapse: collapse; margin-top: 20px; background: white; }
        th, td { padding: 12px; border-bottom: 1px solid #eee; text-align: left; }
        th { background-color: #f8f9fa; color: var(--brand-green); }
        .reporter-info { display: flex; align-items: center; gap: 10px; }
        .reporter-info img { width: 35px; height: 35px; border-radius: 50%; object-fit: cover; border: 1px solid #ddd; }
        .reporter-details { display: flex; flex-direction: column; }
        .reporter-details small { color: #666; font-size: 0.8em; }
        .reason-text { color: #e74c3c; font-style: italic; font-size: 0.9em; max-width: 200px; }
        .btn-primary { background-color: var(--brand-green); color: white; border: none; padding: 5px 15px; border-radius: 4px; cursor: pointer; }
    </style>
</head>
<body>
    <header>
        <img src="images/logo.png" class="logo-corner" onclick="window.location.href='https://healthybite.xo.je/index.php'" style="cursor: pointer;">
        <h2 style="color: var(--brand-green); margin:0;">Admin Control Panel</h2>
        <a href="logout.php" class="btn btn-outline">Log out</a>
    </header>

    <main style="padding: 20px; max-width: 1200px; margin: auto;">
        <div class="card">
            <div class="admin-profile-section" style="display: flex; align-items: center; gap: 15px;">
                <img src="images/default_user.png" class="default-avatar" style="width: 60px; border-radius: 50%;">
                <div>
                    <h2 style="margin:0;">Welcome, Sara</h2>
                    <p style="margin:0; color: #666;">Administrator Account</p>
                </div>
            </div>
            <hr style="border: 0; border-top: 1px solid #eee; margin: 20px 0;">
            <h4 style="margin-bottom: 10px;">My Information</h4>
            <p><strong>Name:</strong> Sara Khalid</p>
            <p><strong>Email:</strong> admin@healthybite.com</p>
        </div>

        <div class="card">
            <h3 style="color: var(--brand-green);">Recent Reports</h3>
            <table>
                <thead>
                    <tr>
                        <th>Recipe Name</th>
                        <th>Reported By</th>
                        <th>Reason</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    
                    $sql = "SELECT 
                                r.id AS report_id, 
                                r.reportReason, 
                                rec.name AS r_name, 
                                rec.id AS r_id,
                                rec.userID AS creator_id,
                                reporter.firstName AS reporterFN, 
                                reporter.lastName AS reporterLN, 
                                reporter.emailAddress AS reporterEmail,
                                reporter.photoFileName AS reporterPhoto
                            FROM report r 
                            LEFT JOIN recipe rec ON r.recipeID = rec.id 
                            LEFT JOIN user reporter ON r.userID = reporter.id";
                    
                    $result = $conn->query($sql);

                    if ($result && $result->num_rows > 0) {
                        while($row = $result->fetch_assoc()) {
                    ?>
                        <tr>
                            <td>
                                <a href="view_recipe.php?id=<?php echo $row['r_id']; ?>" style="color: var(--brand-green); font-weight: bold;">
                                    <?php echo htmlspecialchars($row['r_name'] ?? 'Deleted Recipe'); ?>
                                </a>
                            </td>
                            
                            <td>
                                <div class="reporter-info">
                                    <?php $p = !empty($row['reporterPhoto']) ? $row['reporterPhoto'] : 'default_user.png'; ?>
                                    <img src="images/<?php echo $p; ?>" alt="Reporter">
                                    <div class="reporter-details">
                                        <strong><?php echo htmlspecialchars(($row['reporterFN'] ?? 'Unknown') . " " . ($row['reporterLN'] ?? '')); ?></strong>
                                        <small><?php echo htmlspecialchars($row['reporterEmail'] ?? ''); ?></small>
                                    </div>
                                </div>
                            </td>

                            <td class="reason-text">
                                "<?php echo htmlspecialchars($row['reportReason']); ?>"
                            </td>

                            <td>
                                <form action="handle_action.php" method="POST">
                                    <input type="hidden" name="report_id" value="<?php echo $row['report_id']; ?>">
                                    <input type="hidden" name="user_id" value="<?php echo $row['creator_id']; ?>">
                                    
                                    <label style="font-size: 0.9em; display: block; margin-bottom: 5px;">
                                        <input type="radio" name="action" value="block" required> Block Creator
                                    </label>
                                    <label style="font-size: 0.9em; display: block; margin-bottom: 10px;">
                                        <input type="radio" name="action" value="dismiss"> Dismiss
                                    </label>
                                    <button type="submit" class="btn-primary">Submit</button>
                                </form>
                            </td>
                        </tr>
                    <?php 
                        }
                    } else {
                        echo "<tr><td colspan='4' style='text-align:center; padding: 30px; color: #999;'>No active reports found.</td></tr>";
                    } 
                    ?>
                </tbody>
            </table>
        </div>

        <div class="card" style="margin-top: 30px;">
            <h3 style="color: #c0392b;">Blocked Users History</h3>
            <table id="blockedUsersTable">
                <thead>
                    <tr>
                        <th>Full Name</th>
                        <th>Email Address</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    
                    $blocked = $conn->query("SELECT * FROM blockeduser");
                    if ($blocked && $blocked->num_rows > 0) {
                        while($b = $blocked->fetch_assoc()) {
                            echo "<tr>
                                    <td>{$b['firstName']} {$b['lastName']}</td>
                                    <td>{$b['emailAddress']}</td>
                                    <td style='color: #c0392b; font-weight: bold;'>Banned</td>
                                  </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='3' style='text-align:center; padding: 20px; color: #999;'>No users have been blocked yet.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
</main> 

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function(){

    $('table form').on('submit', function(e){
        e.preventDefault(); 
        
        var form = $(this);
        var actionTaken = form.find('input[name="action"]:checked').val();

        $.ajax({
            url: 'handle_action.php',
            type: 'POST',
            data: form.serialize(),
            success: function(response){

                if(response.trim() === "true") {

                   
                    if(actionTaken === 'block') {

                       
                        form.closest('tr').fadeOut(500, function(){ 
                            $(this).remove(); 
                        });

                        
                        $("#blockedUsersTable").load(location.href + " #blockedUsersTable>*", "");

                    } else {
                        
                        form.closest('tr').fadeOut(500, function(){ 
                            $(this).remove(); 
                        });
                    }
                }
            }
        });
    });
});
</script>

</body>
</html>