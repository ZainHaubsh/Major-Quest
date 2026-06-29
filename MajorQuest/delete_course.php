<?php
session_start();
include 'db.php'; 

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'instructor') {
    header('Location: login.php');
    exit();
}

$course_id = isset($_GET['course_id']) ? intval($_GET['course_id']) : 0;

if ($course_id == 0) {
    die("Invalid course ID.");
}

$course_sql = "SELECT * FROM courses WHERE id = $course_id AND instructor_id = {$_SESSION['user_id']}";
$course_result = $conn->query($course_sql);
$course = $course_result->fetch_assoc();

if (!$course) {
    die("Course not found or you do not have permission to delete this course.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $delete_sql = "DELETE FROM courses WHERE id = $course_id";
    if ($conn->query($delete_sql) === TRUE) {
        echo "<script>alert('Course deleted successfully!'); window.location.href = 'instructor_dashboard.php';</script>";
    } else {
        echo "Error deleting course: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Delete Course</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f4f6f9;
      color: #333;
      margin: 0;
      padding: 0;
    }

    .container {
      max-width: 600px;
      margin: 50px auto;
      padding: 20px;
      background: white;
      border-radius: 10px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
      text-align: center;
    }

    h1 {
      margin-bottom: 20px;
    }

    .btn {
      background-color: #ffc107;
      color: #333;
      padding: 10px 20px;
      border-radius: 5px;
      font-weight: bold;
      border: none;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }

    .btn:hover {
      background-color: #e0a800;
      color: white;
    }

    .back-btn {
      background-color: #0056b3;
      color: white;
      padding: 10px 20px;
      border-radius: 5px;
      font-weight: bold;
      text-decoration: none;
      margin-top: 20px;
    }

    .back-btn:hover {
      background-color: #003d80;
    }
  </style>
</head>
<body>
  <div class="container">
    <h1>Are you sure you want to delete the course?</h1>
    <p><strong><?php echo htmlspecialchars($course['title']); ?></strong></p>
    <form method="POST">
      <button type="submit" class="btn">Yes, Delete</button>
    </form>
    <a href="course_details_instructor.php?course_id=<?php echo $course_id; ?>" class="back-btn">No, Go Back</a>
  </div>
</body>
</html>
