<?php
session_start(); 
include 'db.php'; 

if (!isset($_SESSION['user_id'])) {
    die('Error: User not logged in.');
}

$instructor_id = $_SESSION['user_id']; 

if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $syllabus = $_POST['syllabus'];
    $duration = (int)$_POST['duration'];

    $sql = "INSERT INTO courses (title, description, syllabus, duration, instructor_id) VALUES (?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssii", $title, $description, $syllabus, $duration, $instructor_id);

    if ($stmt->execute()) {
        echo "Course added successfully!";
        header('Location: instructor_dashboard.php'); 
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Create Course</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
  <style>
    body, html {
      margin: 0;
      padding: 0;
      height: 100%;
      font-family: 'Poppins', sans-serif;
      background-color: #f4f6f9;
    }

    .container {
      max-width: 600px;
      width: 90%;
      margin: 50px auto;
      padding: 20px;
      background: white;
      border-radius: 10px;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
      overflow: hidden;
    }

    h2 {
      text-align: center;
      color: #333;
      margin-bottom: 20px;
      font-size: 1.8rem;
    }

    form {
      margin-top: 10px;
    }

    label {
      font-weight: bold;
      display: block;
      color: #555;
      margin-top: 15px;
    }

    input, textarea {
      width: 100%;
      padding: 12px;
      margin-top: 8px;
      margin-bottom: 15px;
      border-radius: 5px;
      border: 1px solid #ddd;
      font-size: 1rem;
      transition: border-color 0.3s ease, box-shadow 0.3s ease;
    }

    textarea {
      resize: vertical;
      min-height: 100px;
    }

    input:focus, textarea:focus {
      border-color: #0056b3;
      outline: none;
      box-shadow: 0 0 5px rgba(0, 86, 179, 0.5);
    }

    .btn {
      display: inline-block;
      width: calc(50% - 10px);
      text-align: center;
      background-color: #ffc107;
      color: #333;
      padding: 12px 0;
      border-radius: 5px;
      font-weight: bold;
      border: none;
      cursor: pointer;
      margin: 5px;
      transition: background-color 0.3s ease, color 0.3s ease;
    }

    .btn:hover {
      background-color: #e0a800;
      color: white;
    }

    .btn.back-btn {
      background-color: #0056b3;
      color: white;
    }

    .btn.back-btn:hover {
      background-color: #003d80;
    }

    @media (max-width: 768px) {
      .btn {
        width: 100%;
        margin-bottom: 10px;
      }
    }

    .back-link {
      text-align: center;
      margin-top: 15px;
    }

    footer {
      text-align: center;
      margin-top: 20px;
      color: #777;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>Create a New Course</h2>
    <form method="POST" action="create_course.php">
      <label for="title">Course Title</label>
      <input type="text" id="title" name="title" placeholder="Enter course title" required>

      <label for="description">Description</label>
      <textarea id="description" name="description" rows="4" placeholder="Enter course description" required></textarea>

      <label for="syllabus">Syllabus</label>
      <textarea id="syllabus" name="syllabus" rows="6" placeholder="Enter course syllabus" required></textarea>

      <label for="duration">Duration (in hours)</label>
      <input type="number" id="duration" name="duration" placeholder="Enter course duration" min="1" required>

      <div style="text-align: center;">
        <button type="submit" class="btn">Create Course</button>
        <a href="instructor_dashboard.php" class="btn back-btn">Back to Dashboard</a>
      </div>
    </form>
  </div>

  <footer>
    &copy; 2025 Major Quest. All Rights Reserved.
  </footer>
</body>
</html>
