<?php
session_start();
include("db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];


    $sql = "SELECT * FROM users WHERE username=?";
    $tmt = $conn->prepare($sql);
    $tmt->bind_param("s", $username);
    $tmt->execute();
    $result = $tmt->get_result();


    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        $hashed_password = $row['password'];
        if (password_verify($password, $hashed_password)) {
            $_SESSION['username'] = $username;
            header("Location: welcome.php"); 
            exit();
        }
        else{
            header("Location:index.php?error=Password iS wrong");
        }
    } else {
        header("Location: index.php?error=Invalid Username or Password");
        exit();
    }
}
?>