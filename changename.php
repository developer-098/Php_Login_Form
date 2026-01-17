<?php
include("db.php");

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM users WHERE id = ?";
    $tmt = $conn->prepare($sql);
    $tmt->bind_param("i", $id);
    $tmt->execute();
    $result = $tmt->get_result();
    $row = $result->fetch_assoc();
} else {
    echo "Data is not coming";
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['fullname'];
    $sql = "UPDATE users SET name = '$name' WHERE id = ?";
    $tmt = $conn->prepare($sql);
    $tmt->bind_param("i", $id);
    if ($tmt->execute() === true) {
        echo "<script>
            alert('Name has been changed successfully!');
            window.location.href = 'welcome.php';
          </script>";
        exit();
    } else {
        echo "Error in query: " . $conn->error;
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Name</title>

    <!-- Internal CSS -->
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #6e8efb, #a777e3);
            margin: 0;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-container {
            background: #fff;
            padding: 40px 35px;
            border-radius: 15px;
            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.2);
            width: 350px;
            text-align: center;
        }

        h2 {
            color: #333;
            margin-bottom: 25px;
        }

        .input-group {
            text-align: left;
            margin-bottom: 20px;
        }

        label {
            font-weight: 600;
            color: #555;
            display: block;
            margin-bottom: 6px;
        }

        input[type="text"] {
            width: 100%;
            padding: 12px 10px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 15px;
            transition: 0.3s;
        }

        input[type="text"]:focus {
            border-color: #6e8efb;
            outline: none;
            box-shadow: 0 0 5px rgba(110, 142, 251, 0.5);
        }

        .login-btn {
            background: linear-gradient(135deg, #6e8efb, #a777e3);
            color: #fff;
            border: none;
            padding: 12px 20px;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            width: 100%;
            transition: 0.3s;
        }

        .login-btn:hover {
            background: linear-gradient(135deg, #5b7dfb, #9568e1);
            transform: translateY(-2px);
        }
    </style>
</head>

<body>
    <div class="login-container">
        <h2>Edit Your Name</h2>
        <form action="changename.php?id=<?php echo $id; ?>" method="POST">
            <div class="input-group">
                <label for="fullname">Enter Your Full Name</label>
                <input type="text" id="fullname" name="fullname" value="<?php echo htmlspecialchars($row['name']); ?>" required>
            </div>
            <button type="submit" class="login-btn">Change</button>
        </form>
    </div>
</body>

</html>