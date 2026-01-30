<?php
session_start();
include 'backend/db.php';

$users = "SELECT * FROM User ORDER BY USER_ID DESC";
$userList = $conn->query($users);

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Admin') {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="styles.css" rel="stylesheet">
</head>
<body>
    <h1>User List</h1>

    <div class="dropdown-menu">
        <div class="user-list-header">
            <button>
                <a href="backend/logout.php">Logout</a>
            </button>
        </div>
    </div>

    <table>
        <colgroup>
            <col class="col-email"> <col class="col-password">
        </colgroup>          
        <tr>
            <th>Email</th>
            <th>Password</th>
        </tr>  
        <tbody>
            <?php
                while ($row = $userList->fetch_assoc()): ?>
            <tr>
                <td><?=htmlspecialchars($row['EMAIL']) ?></td>
                <td><?=htmlspecialchars($row['PASSWORD']) ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</body>
</html>
