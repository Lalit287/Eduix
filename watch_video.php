<?php
// DB connection
$servername = "localhost";
$username = "root";
$password = "";
$database = "user_auth";

$conn = new mysqli($servername, $username, $password, $database);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get video name from URL
$video_name = isset($_GET['video_name']) ? $_GET['video_name'] : '';

if ($video_name !== '') {
    // Prepare statement to avoid SQL injection
    $stmt = $conn->prepare("SELECT video_path FROM videos WHERE video_name = ?");
    $stmt->bind_param("s", $video_name);
    $stmt->execute();
    $stmt->bind_result($video_path);
    
    if ($stmt->fetch()) {
        // Redirect to the video file
        header("Location: " . $video_path);
        exit();
    } else {
        echo "Video not found.";
    }

    $stmt->close();
} else {
    echo "Invalid request.";
}

$conn->close();
?>
