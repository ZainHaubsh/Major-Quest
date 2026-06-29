<?php
session_start();
include 'db.php';

$course_id = $_POST['course_id'];
$user_id = $_SESSION['user_id'];
$rating = intval($_POST['rating']);
$review = $_POST['review'];

$sql = "INSERT INTO course_reviews (course_id, user_id, rating, review) VALUES ($course_id, $user_id, $rating, '$review')";
if ($conn->query($sql)) {
    header("Location: course_details.php?course_id=$course_id");
    exit();
} else {
    echo "Error: " . $conn->error;
}
?>
