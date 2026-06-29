<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'instructor') {
    header('Location: login.php');
    exit();
}

$course_id = isset($_GET['course_id']) ? intval($_GET['course_id']) : 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $deadline = $_POST['deadline'];

    $sql = "INSERT INTO course_assignments (course_id, title, description, due_date) 
            VALUES ('$course_id', '$title', '$description', '$deadline')";

    if ($conn->query($sql) === TRUE) {
        echo "Homework added successfully!";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Add Homework - Major Quest</title>
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f4f6f9;
      color: #333;
      margin: 0;
      padding: 0;
    }

    header {
      background-color: #00274d;
      padding: 20px 0;
      text-align: center;
      color: white;
    }

    header h1 {
      margin: 0;
      font-size: 2rem;
    }

    .container {
      max-width: 800px;
      margin: 20px auto;
      padding: 20px;
      background: white;
      border-radius: 10px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .form-group {
      margin-bottom: 20px;
    }

    .form-group label {
      display: block;
      font-size: 1rem;
      margin-bottom: 5px;
    }

    .form-group input, .form-group textarea {
      width: 100%;
      padding: 10px;
      font-size: 1rem;
      border: 1px solid #ddd;
      border-radius: 5px;
    }

    .form-group textarea {
      resize: none;
      height: 150px;
    }

    button {
      background-color: #ffc107;
      color: #333;
      padding: 12px 20px;
      border: none;
      border-radius: 5px;
      font-size: 1rem;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }

    button:hover {
      background-color: #e0a800;
      color: white;
    }

    .back-btn {
      display: inline-block;
      background-color: #0056b3;
      color: white;
      padding: 10px 20px;
      border-radius: 5px;
      text-decoration: none;
      font-size: 1rem;
      text-align: center;
      margin-top: 20px;
    }

    .back-btn:hover {
      background-color: #003d80;
    }
  </style>
</head>
<body>

<header>
  <h1>Add Homework Assignment</h1>
</header>

<div class="container">
  <form method="POST" action="add_homework.php?course_id=<?php echo $course_id; ?>">
    <div class="form-group">
      <label for="title">Title</label>
      <input type="text" name="title" id="title" required>
    </div>

    <div class="form-group">
      <label for="description">Description</label>
      <textarea name="description" id="description" required></textarea>
    </div>

    <div class="form-group">
      <label for="deadline">Deadline</label>
      <input type="datetime-local" name="deadline" id="deadline" required>
    </div>

    <button type="submit">Add Homework</button>
  </form>

  <a href="course_details_instructor.php?course_id=<?php echo $course_id; ?>" class="back-btn">Back to Course Details</a>
</div>

</body>
</html>
