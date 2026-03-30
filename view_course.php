
<?php
session_start();
require_once "config/database.php";

$database = new Database();
$db = $database->getConnection();

$id = $_GET['id'] ?? 0;

/* Increase views */

$query = "UPDATE courses SET views = views + 1 WHERE id = :id";
$stmt = $db->prepare($query);
$stmt->bindParam(":id",$id);
$stmt->execute();

/* Fetch course */

$query = "SELECT * FROM courses WHERE id = :id";
$stmt = $db->prepare($query);
$stmt->bindParam(":id",$id);
$stmt->execute();
$course = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<h1><?php echo $course['title']; ?></h1>

<p><?php echo $course['description']; ?></p>

<iframe width="700" height="400"
src="<?php echo $course['video_url']; ?>"
frameborder="0" allowfullscreen>
</iframe>