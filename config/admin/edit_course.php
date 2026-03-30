<?php
session_start();
require_once "../database.php";

$database = new Database();
$db = $database->getConnection();

$id = $_GET['id'];

// Fetch the course to pre-fill the form
$query = "SELECT * FROM courses WHERE id=:id";
$stmt = $db->prepare($query);
$stmt->bindParam(":id", $id);
$stmt->execute();
$course = $stmt->fetch(PDO::FETCH_ASSOC);

// Handle form submission
if (isset($_POST['update'])) {

    $title = $_POST['title'];
    $category = $_POST['category'];
    $description = $_POST['description'];

    // Handle image upload
    $image = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];

    if ($image != "") {
        $folder = "../../uploads/" . $image;
        move_uploaded_file($tmp, $folder);

        $query = "UPDATE courses SET
        title=:title,
        category=:category,
        description=:description,
        image_url=:image
        WHERE id=:id";

        $stmt = $db->prepare($query);
        $stmt->bindParam(":image", $image);
    } else {
        $query = "UPDATE courses SET
        title=:title,
        category=:category,
        description=:description
        WHERE id=:id";

        $stmt = $db->prepare($query);
    }

    $stmt->bindParam(":title", $title);
    $stmt->bindParam(":category", $category);
    $stmt->bindParam(":description", $description);
    $stmt->bindParam(":id", $id);

    if ($stmt->execute()) {
        header("Location: dashboard.php?msg=updated");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Edit Course</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial;
        }

        body {
            background: #f4f4f4;
        }

        .navbar {
            background: linear-gradient(135deg, #1e293b, #0f172a);
            color: white;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .nav-links a {
            color: white;
            text-decoration: none;
            margin-left: 2rem;
        }

        .container {
            max-width: 900px;
            margin: 2rem auto;
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        h1 {
            margin-bottom: 20px;
        }

        input,
        textarea {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        button {
            background: #2196f3;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
        }

        button:hover {
            background: #1976d2;
        }

        .back {
            display: inline-block;
            margin-top: 15px;
            text-decoration: none;
            color: #333;
        }
    </style>

</head>

<body>

    <div class="navbar">
        <h2>learnify Admin</h2>
        <div class="nav-links">
            <a href="dashboard.php">Dashboard</a>
            <a href="../logout.php">Logout</a>
        </div>
    </div>

    <div class="container">

        <h1>Edit Course</h1>

        <form method="POST" enctype="multipart/form-data">
            <label>Course Title</label>
            <input type="text" name="title" value="<?php echo $course['title']; ?>" required>

            <label>Category</label>
            <input type="text" name="category" value="<?php echo $course['category']; ?>" required>

            <label>Description</label>
            <textarea name="description" required><?php echo $course['description']; ?></textarea>

            <label>Current Image</label><br>
            <img src="../../uploads/<?php echo $course['image_url']; ?>" style="width:200px;margin-bottom:10px;"><br>

            <label>Change Course Image</label>
            <input type="file" name="image">

            <button type="submit" name="update">Update Course</button>
        </form>

        <a class="back" href="dashboard.php">← Back to Dashboard</a>

    </div>

</body>

</html>