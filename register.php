<?php include("db.php");
?>
<?php

$usernameErr = $fullnameErr = $passwordErr = "";
$hasErr = false;
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST['username']);
    $fullname = trim($_POST['fullname']);
    $password = $_POST['password'];

    if (empty($username)) {
        $usernameErr = "username is required";
        $hasErr = true;
    }

    if (empty($fullname)) {
        $fullnameErr = "Name is required";
        $hasErr = true;
    } elseif (!preg_match("/^[a-zA-Z ]+$/", $fullname)) {
        $fullnameErr = "Name should contain only letters and spaces";
        $hasErr = true;
    }

    if (empty($password)) {
        $passwordErr = "Password is required";
        $hasErr = true;
    } elseif (strlen($_POST['password'])<8) {
        $passwordErr = "Password must at least 8 character";
        $hasErr = true;
    }

    if (!$hasErr) {
        $hashed_password = password_hash($_POST['password'],PASSWORD_DEFAULT);
        $sql = "INSERT INTO users (username,name, password) VALUES (?,?,?)";
        $tmt = $conn->prepare($sql);
        $tmt->bind_param("sss", $username, $fullname, $hashed_password);
        if ($tmt->execute() === true) {
            echo "<script>alert('data inserted successfully')</script>";
            header("Location: welcome.php");
            exit();
        } else {
            echo "Error" . $conn->error;
        }
    }
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Form</title>
    <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"> -->
    <link rel="stylesheet" href="style.css">

</head>

<body>
    <div class="login-container">
        <h2>Create New Account</h2>
        <form action="register.php" method="POST">
            <div class="input-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" >
                <span class="text-danger small"><?php echo "$usernameErr" ?></span>
            </div>
            <div class="input-group">
                <label for="fullname">Enter Your Full Name</label>
                <input type="text" id="fullname" name="fullname" >
                <span class="text-danger small"><?php echo "$fullnameErr" ?></span>
            </div>
            <div class="input-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" >
                <span class="text-danger small"><?php echo "$passwordErr" ?></span>
            </div>
            <button type="submit" class="login-btn">Sign Up</button>
        </form>
    </div>
</body>

</html>