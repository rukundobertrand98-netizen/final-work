<?php
session_start();

// Include database connection
require_once "config/database.php"; // your database.php path

if (isset($_POST['submit'])) {

    $username = $_POST['username'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if ($username && $email && $password) {
        $database = new Database();
        $db = $database->getConnection();

        // Hash the password securely
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $query = "INSERT INTO users (username, email, password) VALUES (:username, :email, :password)";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':password', $hashedPassword);

        if ($stmt->execute()) {
            $_SESSION['user_id'] = $db->lastInsertId();
            $_SESSION['username'] = $username;
            // Redirect to Home after successful signup
            header("Location: Home.php");
            exit();
        } else {
            $error_message = "Error registering user.";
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
        /* Keep your CSS unchanged */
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
            height: auto;
            padding-bottom: 20px;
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

        .display {
            border: 1px solid black;
            border-radius: 5px;
            margin-top: 0.5cm;
            background-color: silver;
            height: auto;
            padding: 5px;
        }

        header {
            top: 0;
            background-color: rgb(40, 40, 40);
            text-align: center;
            padding: 30px;
        }

        .link1 {
            margin-left: 2cm;
        }

        header a {
            color: white;
            margin-left: 2cm;
            text-decoration: none;
        }
    </style>
    <title>User Registration</title>
</head>

<body>
    
    <div class="Contain">
        <center>
            <h2>Registration</h2><br><br><br>
        </center>
        <form action="" method="POST">
            <label>Username</label> <br><br>
            <input type="text" name="username" required> <br><br>

            <label>Email</label> <br><br>
            <input type="email" name="email" required> <br><br>

            <label>Password</label> <br><br>
            <input type="password" name="password" required> <br><br>

            <input type="submit" name="submit" class="submit" value="Register">
        </form>

        <div class="display">
            <?php
            if (isset($success_message)) {
                echo "<span style='color:green'>$success_message</span>";
            }
            if (isset($error_message)) {
                echo "<span style='color:red'>$error_message</span>";
            }
            ?>
        </div>
        <p> Already have an account? <a href="login.php">Login</a></p>    

    </div>
</body>
</html>