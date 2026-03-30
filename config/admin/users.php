<?php
session_start();
require_once "../database.php";

if (!isset($_SESSION['user_id']) || $_SESSION['user_type']!='admin'){
    header("Location: ../../login.php");
    exit();
}

$database = new Database();
$db = $database->getConnection();

/* DELETE USER */
if(isset($_GET['delete'])){
    $id=$_GET['delete'];
    $query="DELETE FROM users WHERE user_id=:id";
    $stmt=$db->prepare($query);
    $stmt->bindParam(":id",$id);
    $stmt->execute();
    header("Location: users.php");
    exit();
}

/* UPDATE USER TYPE */
if(isset($_GET['role']) && isset($_GET['id'])){
    $id = $_GET['id'];
    $role = $_GET['role'];
    $query="UPDATE users SET user_type=:role WHERE user_id=:id";
    $stmt=$db->prepare($query);
    $stmt->bindParam(":role",$role);
    $stmt->bindParam(":id",$id);
    $stmt->execute();
    header("Location: users.php");
    exit();
}

/* FETCH USERS */
$query="SELECT * FROM users";
$stmt=$db->prepare($query);
$stmt->execute();
$users=$stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>User Management - Admin</title>
<style>
/* RESET */
* {
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family: 'Inter', sans-serif;
}

/* SIDEBAR */
.sidebar {
    position: fixed;
    left: 0;
    top: 0;
    width: 220px;
    height: 100%;
    background: #111827;
    padding-top: 20px;
}

.sidebar h2 {
    color: white;
    text-align: center;
    margin-bottom: 20px;
}

.sidebar a {
    display: block;
    color: white;
    padding: 12px 20px;
    text-decoration: none;
    margin-bottom: 5px;
    transition: 0.3s;
}

.sidebar a:hover {
    background: #374151;
    border-left: 4px solid #f97316;
}

/* MAIN CONTENT */
.main {
    margin-left: 220px;
    padding: 30px;
    background: #f4f4f4;
    min-height: 100vh;
}

/* HEADER */
h2.page-title {
    margin-bottom: 20px;
    color: #111827;
}

/* TABLE */
table {
    width: 100%;
    border-collapse: collapse;
    background: white;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
}

table th, table td {
    padding: 12px 15px;
    text-align: left;
}

table th {
    background: #111827;
    color: white;
}

table tr:nth-child(even) {
    background: #f4f4f4;
}

table tr:hover {
    background: #e2e8f0;
}

.actions a, .role-change a {
    padding: 6px 12px;
    border-radius: 5px;
    color: white;
    text-decoration: none;
    font-weight: 500;
    transition: 0.3s;
}

.actions a.delete {
    background: #ef4444;
}

.actions a.delete:hover {
    background: #dc2626;
}

.role-change a.make-admin {
    background: #3b82f6;
}

.role-change a.make-admin:hover {
    background: #2563eb;
}

.role-change a.remove-admin {
    background: #f97316;
}

.role-change a.remove-admin:hover {
    background: #ea580c;
}
</style>
</head>
<body>

<div class="sidebar">
    <h2>Admin Panel</h2>
    <a href="dashboard.php">Dashboard</a>
    <a href="users.php">Users</a>
    <a href="add_course.php">Add Course</a>
    <a href="../../Home.php">View Site</a>
    <a href="../../logout.php">Logout</a>
</div>

<div class="main">
<h2 class="page-title">User Management</h2>

<table>
<tr>
    <th>ID</th>
    <th>Username</th>
    <th>Email</th>
    <th>Role</th>
    <th>Change Role</th>
    <th>Action</th>
</tr>

<?php foreach($users as $user): ?>
<tr>
    <td><?php echo $user['user_id']; ?></td>
    <td><?php echo $user['username']; ?></td>
    <td><?php echo $user['email']; ?></td>
    <td><?php echo $user['user_type']; ?></td>
    <td class="role-change">
        <?php if($user['user_type']=="user"): ?>
            <a href="?id=<?php echo $user['user_id']; ?>&role=admin" class="make-admin">Make Admin</a>
        <?php else: ?>
            <a href="?id=<?php echo $user['user_id']; ?>&role=user" class="remove-admin">Remove Admin</a>
        <?php endif; ?>
    </td>
    <td class="actions">
        <a href="?delete=<?php echo $user['user_id']; ?>" class="delete" onclick="return confirm('Delete this user?')">Delete</a>
    </td>
</tr>
<?php endforeach; ?>

</table>
</div>

</body>
</html>