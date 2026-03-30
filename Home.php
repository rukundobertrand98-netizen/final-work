<?php
session_start();
require_once __DIR__ . "/config/database.php";

$database = new Database();
$db = $database->getConnection();

$query = "SELECT * FROM courses ORDER BY created_at DESC";
$stmt = $db->prepare($query);
$stmt->execute();
$courses = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Courses</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: rgb(245, 245, 245);
            margin: 0;
            padding: 0;
        }

        header {
            top: 0;
            background-color: rgb(40, 40, 40);
            text-align: center;
            padding: 20px 0;
        }

        .link1 a {
            color: white;
            margin: 0 15px;
            text-decoration: none;
            font-weight: bold;
        }

        .link1 a:hover {

            color: rgb(40, 167, 6);
        }

        .welcom {
            position: relative;
            width: 100%;
            height: 400px;
            overflow: hidden;
            text-align: center;
            color: white;
            border-radius: 2px;
        }

        /* Add a soft shadow under the slideshow using pseudo-element */
        .welcom::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 100px;
            /* height of shadow */
            background: linear-gradient(to top, rgba(0, 0, 0, 0.4), transparent);
            pointer-events: none;
            z-index: 1;
        }

        .welcom img {
            width: 100%;
            height: 400px;
            object-fit: cover;
            position: absolute;
            top: 0;
            left: 0;
            opacity: 0;
            transition: opacity 1s ease-in-out;
            border-radius: 2px;
            z-index: 0;
        }

        .welcom img.active {
            opacity: 1;
        }

        .welcom-text {
            position: relative;
            z-index: 2;
            top: 50%;
            transform: translateY(-50%);
            padding: 0 20px;
        }

        .welcom h2 {
            font-size: 36px;
            margin: 0 0 15px 0;
            text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.5);
        }

        .welcom p {
            font-size: 18px;
            line-height: 1.5;
            text-shadow: 1px 1px 5px rgba(0, 0, 0, 0.5);
        }

        .container {
            width: 90%;
            margin: 40px auto;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .card {
            background: white;
            padding: 15px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.15);
            border-radius: 8px;
            text-align: center;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0px 8px 20px rgba(0, 0, 0, 0.2);
        }

        .card img {
            width: 100%;
            height: 180px;
            object-fit: cover;
            border-radius: 8px;
        }

        .card h3 {
            margin-top: 15px;
            font-size: 20px;
        }

        .card p {
            color: gray;
            font-size: 14px;
            min-height: 50px;
        }

        button {
            background-color: rgb(40, 167, 69);
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 4px;
            cursor: pointer;
            margin-top: 10px;
        }

        button:hover {
            background-color: rgb(30, 140, 50);
        }

        footer {
            background-color: rgb(40, 40, 40);
            color: white;
            text-align: center;
            padding: 15px;
            margin-top: 40px;
        }

        @media (max-width: 900px) {
            .container {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 600px) {
            .container {
                grid-template-columns: 1fr;
            }

            .welcom h2 {
                font-size: 28px;
            }

            .welcom p {
                font-size: 16px;
            }
        }

        .c {
            text-align: center;
            margin-top: 40px;
            border: 1px solid black;
            width: 200px;
            margin-left: auto;
            margin-right: auto;
            border-radius: 10px;
        }
    </style>
</head>

<body>
    <header>
        <div class="link1">
            <a href="Home.php">Home</a>
            <?php if (isset($_SESSION['username'])): ?>
                <a href="#">Welcome <?php echo htmlspecialchars($_SESSION['username']); ?></a>
                <a href="logout.php">Logout</a>
            <?php else: ?>
                <a href="lagin.php">Login</a>
            <?php endif; ?>
        </div>
    </header>

    <div class="welcom">
        <img src="school1.jpg" class="active" alt="School Image 1">
        <img src="school2.jpg" alt="School Image 2">
        <img src="school3.jpg" alt="School Image 3">
        <div class="welcom-text">
            <h2>🏫 Welcome To our Sky Company Site</h2>
            <p>Sky Company helps students learn Software Engineering by teaching programming, web development, and modern technology skills.<br>
                It provides practical training and guidance to help learners become professional software developers</p>
        </div>
    </div>
    <div class="c">
        <center>
            <h2>Our Courses</h2>
        </center>
    </div>
    <div class="container">
        <?php if (count($courses) > 0): ?>
            <?php foreach ($courses as $course): ?>
                <div class="card">
                    <h3><?php echo htmlspecialchars($course['title']); ?></h3>
                    <img src="uploads/<?php echo htmlspecialchars($course['image_url']); ?>" alt="course">
                    <p><?php echo htmlspecialchars($course['description']); ?></p>

                    <?php if (!empty($course['video_url'])): ?>
                        <button onclick="showVideo(this, '<?php echo htmlspecialchars($course['video_url']); ?>')">
                            Learn More
                        </button>

                        <div class="video-container" style="margin-top:10px;"></div>
                    <?php endif; ?>

                    <script>
function showVideo(button, url) {
    let container = button.nextElementSibling;

    let videoId = '';
    if (url.includes("watch?v=")) {
        videoId = url.split("watch?v=")[1];
    } else if (url.includes("youtu.be/")) {
        videoId = url.split("youtu.be/")[1];
    }

    if (videoId.includes("&")) {
        videoId = videoId.split("&")[0];
    }

    container.innerHTML = `
        <iframe width="100%" height="200"
            src="https://www.youtube.com/embed/${videoId}"
            frameborder="0"
            allowfullscreen>
        </iframe>
    `;
}
</script>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p style="text-align:center; font-size:18px;">No courses found. Admin has not added any courses yet.</p>
        <?php endif; ?>
    </div>

    <footer>
        © 2024 YourWebsite. All rights reserved.
    </footer>

    <script>
        // Simple slideshow
        let slides = document.querySelectorAll('.welcom img');
        let current = 0;

        function showNextSlide() {
            slides[current].classList.remove('active');
            current = (current + 1) % slides.length;
            slides[current].classList.add('active');
        }

        setInterval(showNextSlide, 4000); // Change every 4 seconds
    </script>
</body>

</html>