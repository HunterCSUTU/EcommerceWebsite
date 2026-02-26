<?php

session_start();

$conn = new mysqli("localhost", "root", "", "proj_db");

if($conn->connect_error) {
    die("Connect failed: " . $conn->connect_error);
}

$login_failed = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $username = $_POST['username'];
    $password = $_POST['password'];

    $statement = $conn->prepare("
    SELECT 
        password_hash 
    FROM
        users
    WHERE 
        username = ?
    LIMIT
        1
    ");
    $statement->bind_param("s", $username);
    $statement->execute();
    $statement->bind_result($stored_password_hash);
    $statement->fetch();
    $statement->close();

    if ($stored_password_hash && password_verify($password, $stored_password_hash)) {
        $stmt = $conn->prepare("
            SELECT 
                user_id
            FROM
                users
            WHERE
                username = ?
        ");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->bind_result($user_id);
        $stmt->fetch();
        $stmt->close();

        $_SESSION['user_id'] = $user_id;
        $_SESSION['username'] = $username;


        header("Location: home.php");
        exit();
    }

    else {
        $login_failed = true;
    }


}


?>


<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <style>
        body {
            background-color: #444e98ff;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .login-box {
            background-color: #fff;
            padding: 20px 25px;
            border: 1px solid #2a00d3ff;
            border-radius: 5px;
        }

        h2 {
            text-align: center;
            margin-bottom: 15px;
        }

        label {
            display: block;
            margin-top: 10px;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 7px;
            margin-top: 5px;
        }

        button {
            margin-top: 15px;
            width: 100%;
            padding: 8px;
            background-color: #007BFF;
        }

        button:hover {
            background-color: #18a826ff;
        }
    </style>
</head>
<body>
    <div class="login-box">

    <h2>Login Form</h2>
    <form action="login.php" method="POST">
        <label>Username: </label>
        <input type="text" name="username"><br>

        <label>Password: </label>
        <input type="password" name="password"><br>

        <button type="submit">Submit</button>
    </form> 

    <?php if ($login_failed): ?>
        <h2>username or password is invalid</h2>
    <?php endif; ?>

    <p>
        Don't have a login? <a href="signUpSheet.php">Sign up here!</a>
    </p>

    </div>

</body>
</html>