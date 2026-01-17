<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}
?>
<?php
include("db.php");
$username = $_SESSION['username'];
$sql = "SELECT * FROM users WHERE username= ?";
$tmt = $conn->prepare($sql);
$tmt->bind_param("s",$username);
$tmt->execute();
$result=$tmt->get_result();
$row = $result->fetch_assoc();
$_SESSION['id'] = $row['id'];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome</title>
    <link rel="stylesheet" href="welcome.css">
</head>

<body>

    <div class="container">
        <div class="box">
            <div class="content">
                <h2>Welcome, <?php echo $row['name']; ?>!</h2>
                <h2>Welcome, <?php echo $row['id']; ?>!</h2>
            </div>
            <div class="btn-container">
                <div class="button">
                    <a href="logout.php">Logout</a>
                    <a href="changename.php?id=<?php echo htmlspecialchars($row['id']); ?>">Edit Your Name</a>
                    <a href="changepassword.php?id=<?php echo htmlspecialchars($row['id']); ?>">Change Password</a>
                </div>
            </div>
        </div>
    </div>
</body>

</html>