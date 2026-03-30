<?php
session_start();

// Include database connection
require_once "config/database.php";

if (isset($_POST['submit'])) {

    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if ($username && $password) {

        $database = new Database();
        $db = $database->getConnection();

        $query = "SELECT * FROM users WHERE username = :username";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':username', $username);
        $stmt->execute();

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {

            if ($password == $user['password']) {

                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['user_type'] = $user['user_type'];

                if ($user['user_type'] == "admin") {
                    header("Location: config/admin/dashboard.php");
                } else {
                    header("Location: Home.php");
                }

                exit();
            } else {
                $error_message = "Incorrect password!";
            }
        } else {
            $error_message = "User not found!";
        }
    } else {
        $error_message = "Please fill in all fields.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        /* Your existing CSS unchanged */
        * {
            padding: 0;
            margin: 0;
        }

        body {
            background-image: url('https://images.unsplash.com/photo-1506744038136-46273834b3fb');
            font-family: Arial;
            background-size: Cover;
            background-position: center;
            height: 100vh;
            justify-content: center;
            align-items: center;
        }

        h1 {
            color: darkblue;
            text-align: center;
        }

        .Contain {
            margin-top: 2cm;
            margin-left: 40%;
            border: 0px solid black;
            border-radius: 5px;
            background-color: white;
            width: 30%;
            height: 11cm;
        }

        form {
            margin-left: 20%;
        }

        input {
            width: 7cm;
            height: 1cm;
        }

        .submit {
            background-color: green;
            border-style: none;
        }

        header {
            top: 0;
            background-color: rgb(40, 40, 40);
            text-align: center;
            padding: 30px;
        }

        .link1 {
            margin-left: 30%;
            display: flex;
        }

        header a {
            color: white;
            margin-left: 2cm;
            text-decoration: none;
        }

        .error {
            color: red;
            margin-top: 10px;
            margin-left: 20%;
        }
    </style>
    <title>Login</title>
</head>

<body>
    
    <div class="Contain">
        <center>
            <h2>Login Form</h2><br><br><br>
        </center>
        <form action="" method="POST">
            <label>Username</label> <br><br>
            <input type="text" name="username" required> <br><br>

            <label>Password</label> <br><br>
            <input type="password" name="password" required> <br><br>

            <input type="submit" name="submit" class="submit" value="Login">
        </form>

        <?php
        if (isset($error_message)) {
            echo "<div class='error'>$error_message</div>";
        }
        ?>
        <br><br>
        <p> Dont have an account? <a href="Login2.php">Create Account</a></p>    
    </div>
        
</body>

</html>