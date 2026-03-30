<?php
session_start();

require_once "../database.php";

$database = new Database();
$db = $database->getConnection();

/* ================= ADMIN PROTECTION ================= */

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'admin') {
    header("Location: ../../login.php");
    exit();
}

/* ================= DASHBOARD STATISTICS ================= */

// Total Users
$queryUsers = "SELECT COUNT(*) as total_users FROM users";
$stmtUsers = $db->prepare($queryUsers);
$stmtUsers->execute();
$totalUsers = $stmtUsers->fetch(PDO::FETCH_ASSOC)['total_users'];

// Total Courses
$queryCourses = "SELECT COUNT(*) as total_courses FROM courses";
$stmtCourses = $db->prepare($queryCourses);
$stmtCourses->execute();
$totalCourses = $stmtCourses->fetch(PDO::FETCH_ASSOC)['total_courses'];

// Total Admins
$queryAdmins = "SELECT COUNT(*) as total_admins FROM users WHERE user_type='admin'";
$stmtAdmins = $db->prepare($queryAdmins);
$stmtAdmins->execute();
$totalAdmins = $stmtAdmins->fetch(PDO::FETCH_ASSOC)['total_admins'];

/* ================= DELETE COURSE ================= */

if (isset($_GET['delete'])) {

    $id = $_GET['delete'];

    $query = "DELETE FROM courses WHERE id = :id";

    $stmt = $db->prepare($query);

    $stmt->bindParam(':id', $id);

    if ($stmt->execute()) {

        header("Location: dashboard.php?msg=deleted");
        exit();
    }
}

/* ================= FETCH COURSES ================= */

$query = "SELECT c.*, u.username as creator 
          FROM courses c
          LEFT JOIN users u ON c.created_by = u.user_id
          ORDER BY c.created_at DESC";

$stmt = $db->prepare($query);
$stmt->execute();
$courses = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Admin Dashboard</title>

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

/* SIDEBAR */

.sidebar{
position:fixed;
left:0;
top:0;
width:220px;
height:100%;
background:#111827;
padding-top:20px;
}

.sidebar h2{
color:white;
text-align:center;
margin-bottom:30px;
}

.sidebar a{
display:block;
color:white;
padding:12px 20px;
text-decoration:none;
}

.sidebar a:hover{
background:#374151;
}

/* MAIN CONTENT */

.main{
margin-left:220px;
}

/* NAVBAR */

.navbar{
background:#111827;
color:white;
padding:15px 40px;
display:flex;
justify-content:space-between;
align-items:center;
}

/* CONTAINER */

.container{
max-width:1200px;
margin:auto;
padding:30px;
}

/* STATISTICS */

.stats{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
gap:20px;
margin-bottom:40px;
}

.stat-card{
background:white;
padding:25px;
text-align:center;
border-radius:10px;
box-shadow:0 4px 6px rgba(0,0,0,0.1);
}

.stat-card h2{
font-size:35px;
color:#f97316;
}

.stat-card p{
margin-top:5px;
color:#555;
}

/* HEADER */

.header{
display:flex;
justify-content:space-between;
align-items:center;
margin-bottom:30px;
}

.add-btn{
background:#f97316;
color:white;
padding:10px 20px;
text-decoration:none;
border-radius:5px;
}

.add-btn:hover{
background:#ea580c;
}

/* MESSAGE */

.message{
background:#22c55e;
color:white;
padding:10px;
margin-bottom:20px;
border-radius:5px;
}

/* COURSES */

.courses-grid{
display:grid;
grid-template-columns:repeat(auto-fill,minmax(320px,1fr));
gap:20px;
}

.course-card{
background:white;
border-radius:10px;
overflow:hidden;
box-shadow:0 4px 6px rgba(0,0,0,0.1);
}

.course-image{
width:100%;
height:180px;
object-fit:cover;
}

.course-content{
padding:20px;
}

.course-title{
font-size:20px;
margin-bottom:5px;
}

.course-category{
color:#f97316;
font-weight:bold;
margin-bottom:10px;
}

.course-description{
color:#666;
margin-bottom:10px;
}

.course-meta{
font-size:13px;
color:#999;
margin-bottom:10px;
}

.actions{
display:flex;
gap:10px;
padding:15px;
}

.edit-btn{
background:#3b82f6;
color:white;
padding:6px 12px;
text-decoration:none;
border-radius:5px;
}

.delete-btn{
background:#ef4444;
color:white;
padding:6px 12px;
text-decoration:none;
border-radius:5px;
}

.edit-btn:hover{
background:#2563eb;
}

.delete-btn:hover{
background:#dc2626;
}

.no-courses{
text-align:center;
background:white;
padding:40px;
border-radius:10px;
}

</style>

</head>

<body>

<!-- SIDEBAR -->

<div class="sidebar">

<h2>Admin Panel</h2>

<a href="dashboard.php">Dashboard</a>

<a href="users.php">Users</a>

<a href="add_course.php">Add Course</a>

<a href="../../Home.php">View Site</a>

<a href="../../logout.php">Logout</a>

</div>


<div class="main">

<!-- NAVBAR -->

<div class="navbar">

<h2>Welcome Admin: <?php echo $_SESSION['username']; ?></h2>

</div>

<div class="container">

<!-- STATISTICS -->

<div class="stats">

<div class="stat-card">
<h2><?php echo $totalUsers; ?></h2>
<p>Total Users</p>
</div>

<div class="stat-card">
<h2><?php echo $totalCourses; ?></h2>
<p>Total Courses</p>
</div>

<div class="stat-card">
<h2><?php echo $totalAdmins; ?></h2>
<p>Total Admins</p>
</div>

</div>

<!-- HEADER -->

<div class="header">

<h1>Course Management</h1>

<a href="add_course.php" class="add-btn">+ Add Course</a>

</div>

<?php if(isset($_GET['msg'])): ?>

<div class="message">

<?php
if($_GET['msg']=="added") echo "Course added successfully!";
if($_GET['msg']=="updated") echo "Course updated successfully!";
if($_GET['msg']=="deleted") echo "Course deleted successfully!";
?>

</div>

<?php endif; ?>

<!-- COURSES -->

<?php if(count($courses)>0): ?>

<div class="courses-grid">

<?php foreach($courses as $course): ?>

<div class="course-card">

<img src="../../uploads/<?php echo htmlspecialchars($course['image_url']); ?>" class="course-image">

<div class="course-content">

<h3 class="course-title"><?php echo htmlspecialchars($course['title']); ?></h3>

<div class="course-category"><?php echo htmlspecialchars($course['category']); ?></div>

<p class="course-description">

<?php echo substr(htmlspecialchars($course['description']),0,100).'...'; ?>

</p>

<div class="course-meta">

Added by: <?php echo htmlspecialchars($course['creator'] ?: 'Admin'); ?><br>

<?php echo date('M d, Y', strtotime($course['created_at'])); ?><br>

Views: <?php echo $course['views']; ?>

</div>

</div>

<div class="actions">

<a href="edit_course.php?id=<?php echo $course['id']; ?>" class="edit-btn">Edit</a>

<a href="?delete=<?php echo $course['id']; ?>" 
class="delete-btn"
onclick="return confirm('Are you sure you want to delete this course?')">

Delete

</a>

</div>

</div>

<?php endforeach; ?>

</div>

<?php else: ?>

<div class="no-courses">

<h2>No courses found</h2>

<p>Click "Add Course" to create your first course.</p>

</div>

<?php endif; ?>

</div>

</div>

</body>

</html>