<?php
$servername = "localhost";
$username = "root"; 
$password = "AGTAman@098";
$dbname = "user_db";


$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
// else{
//     echo"coonected";
// }
?>
