<?php
session_start();
require_once "../database.php";

$database = new Database();
$db = $database->getConnection();

if(isset($_POST['submit'])){

    $title = $_POST['title'];
    $category = $_POST['category'];
    $description = $_POST['description'];
    $video_url = $_POST['video_url']; // new field for YouTube link

    $image = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];

    $folder = "../../uploads/".$image;

    move_uploaded_file($tmp,$folder);

    $query = "INSERT INTO courses
    (title,category,description,image_url,video_url,created_by)
    VALUES
    (:title,:category,:description,:image_url,:video_url,:created_by)";

    $stmt = $db->prepare($query);

    $stmt->bindParam(":title",$title);
    $stmt->bindParam(":category",$category);
    $stmt->bindParam(":description",$description);
    $stmt->bindParam(":image_url",$image);
    $stmt->bindParam(":video_url",$video_url);
    $stmt->bindParam(":created_by",$_SESSION['user_id']);

    if($stmt->execute()){
        header("Location: dashboard.php?msg=added");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Course</title>

<style>
*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial;
}

body{
background:#f4f4f4;
}

.navbar{
background:linear-gradient(135deg,#1e293b,#0f172a);
color:white;
padding:1rem 2rem;
display:flex;
justify-content:space-between;
align-items:center;
}

.nav-links a{
color:white;
text-decoration:none;
margin-left:2rem;
}

.container{
max-width:900px;
margin:2rem auto;
background:white;
padding:2rem;
border-radius:10px;
box-shadow:0 4px 6px rgba(0,0,0,0.1);
}

h1{
margin-bottom:20px;
}

input,textarea{
width:100%;
padding:10px;
margin-top:5px;
margin-bottom:15px;
border:1px solid #ccc;
border-radius:6px;
}

button{
background:#f97316;
color:white;
border:none;
padding:10px 20px;
border-radius:6px;
cursor:pointer;
font-weight:bold;
}

button:hover{
background:#ea580c;
}

.back{
display:inline-block;
margin-top:15px;
text-decoration:none;
color:#333;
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

<h1>Add New Course</h1>
<form method="POST" enctype="multipart/form-data">

<label>Course Title</label>
<input type="text" name="title" required>

<label>Category</label>
<input type="text" name="category" required>

<label>Description</label>
<textarea name="description" required></textarea>

<label>Course Image</label>
<input type="file" name="image" required>

<label>YouTube Video Link</label>
<input type="url" name="video_url" placeholder="https://youtu.be/..." required>

<button type="submit" name="submit">Add Course</button>

</form>

<a class="back" href="dashboard.php">← Back to Dashboard</a>

</div>

</body>
</html>