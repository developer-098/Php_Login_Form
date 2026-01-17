<?php
session_start();

include("db.php");

if (!isset($_SESSION['id'])) {
    die("Unauthorized access.");
}
// if (isset($_GET['id'])) {
$id = $_SESSION['id'];
$sql = "SELECT * from users where id = $id";
$result = $conn->query($sql);
$row = $result->fetch_assoc();



if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $old_password = $_POST['password'];
    $new_password = $_POST['passwordnew'];
    $conf_password = $_POST['passwordnew2'];


    if (password_verify($old_password, $row['password'])) {
        if ($new_password == $conf_password) {
            $hashed_new_password = password_hash($new_password, PASSWORD_DEFAULT);
            $sql = "UPDATE users SET password = ? where id = ?";
            $tmt = $conn->prepare($sql);
            $tmt->bind_param("si", $hashed_new_password, $id);
            if ($tmt->execute()) {
                echo "<script>alert('Password Has Been Changed');window.location.href= 'welcome.php';</script>";
                exit();
            } 
            else {
                echo "<script>alert('Error Password Not Changed')</script>";
            }
        }
        else {
            echo "<script>alert('Enter Both Password Same');window.history.back();</script>";

        }
    } 
    else {
        echo "<script>alert('previous Password is wrong');window.history.back();</script>";
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Form</title>
    <!-- <link rel="stylesheet" href="style.css"> -->
      <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #74ABE2, #5563DE);
            margin: 0;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-container {
            background-color: #fff;
            padding: 40px 35px;
            border-radius: 15px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.15);
            width: 360px;
            text-align: center;
        }

        h2 {
            margin-bottom: 25px;
            color: #333;
        }

        .input-group {
            text-align: left;
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-weight: 600;
            color: #444;
            margin-bottom: 6px;
        }

        input[type="password"] {
            width: 100%;
            padding: 12px 10px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 15px;
            transition: 0.3s ease;
        }

        input[type="password"]:focus {
            border-color: #5563DE;
            outline: none;
            box-shadow: 0 0 5px rgba(85, 99, 222, 0.4);
        }

        .login-btn {
            background: linear-gradient(135deg, #5563DE, #74ABE2);
            color: #fff;
            border: none;
            padding: 12px;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            width: 100%;
            transition: all 0.3s ease;
        }

        .login-btn:hover {
            background: linear-gradient(135deg, #4652d4, #699ce1);
            transform: translateY(-2px);
        }

        @media (max-width: 480px) {
            .login-container {
                width: 90%;
                padding: 30px 20px;
            }

            h2 {
                font-size: 20px;
            }

            input[type="password"] {
                font-size: 14px;
            }
        }
    </style>
</head>

<body>
    <div class="login-container">
        <h2>Edit Your Name</h2>
        <form action="changepassword.php" method="POST">
            <div class="input-group">
                <label for="password">Enter Previous Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            <div class="input-group">
                <label for="password">New Password</label>
                <input type="password" id="password" name="passwordnew" required>
            </div>
            <div class="input-group">
                <label for="password2">Confirm Password</label>
                <input type="password" id="password2" name="passwordnew2" required>
            </div>
            <button type="submit" class="login-btn">Change</button>
        </form>
    </div>
</body>

</html>