<?php
session_start();
include 'db.php'; 

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'instructor') {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT * FROM courses WHERE instructor_id = $user_id";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Instructor Dashboard</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
  <style>
    body {
      margin: 0;
      padding: 0;
      font-family: 'Poppins', sans-serif;
      background-color: #f4f6f9;
      color: #333;
    }

    header {
      background-color: #00274d;
      color: white;
      padding: 20px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    header h1 {
      margin: 0;
      font-size: 2rem;
    }

    .header-buttons a {
      background-color: #ffc107;
      color: #333;
      padding: 10px 15px;
      border-radius: 5px;
      text-decoration: none;
      font-weight: bold;
      transition: background-color 0.3s ease;
      margin-right: 10px;
    }

    .header-buttons a:hover {
      background-color: #e0a800;
      color: white;
    }

    .language-select {
      display: flex;
      align-items: center;
    }

    .language-select select {
      padding: 5px;
      font-size: 1rem;
      border-radius: 5px;
      margin-top: 10px;
    }

    .container {
      max-width: 1200px;
      margin: 20px auto;
      padding: 20px;
    }

    .button-group {
      text-align: center;
      margin-bottom: 20px;
    }

    .button-group a {
      text-decoration: none;
      margin: 0 10px;
      padding: 10px 20px;
      background-color: #ffc107;
      color: #333;
      border-radius: 5px;
      font-weight: bold;
      transition: background-color 0.3s ease;
    }

    .button-group a:hover {
      background-color: #e0a800;
      color: white;
    }

    .courses-list {
      display: flex;
      flex-wrap: wrap;
      gap: 20px;
    }

    .course-card {
      background-color: white;
      border: 1px solid #ddd;
      border-radius: 8px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
      padding: 15px;
      width: calc(33.333% - 20px);
      box-sizing: border-box;
    }

    .course-card h3 {
      margin: 0 0 10px;
      font-size: 1.2rem;
      color: #0056b3;
    }

    .course-card p {
      margin: 0 0 10px;
      color: #555;
    }

    .course-card a {
      text-decoration: none;
      background-color: #0056b3;
      color: white;
      padding: 8px 15px;
      border-radius: 5px;
      font-size: 0.9rem;
      font-weight: bold;
      display: inline-block;
      transition: background-color 0.3s ease;
    }

    .course-card a:hover {
      background-color: #003d80;
    }

    footer {
      text-align: center;
      padding: 10px;
      background-color: #00274d;
      color: white;
      margin-top: 20px;
    }

    @media (max-width: 768px) {
      .course-card {
        width: calc(50% - 20px);
      }
    }

    @media (max-width: 480px) {
      .course-card {
        width: 100%;
      }
    }
  </style>
</head>
<body>
  <header>
    <h1>Welcome, Instructor</h1>
    <div class="header-buttons">
      <a href="instructor_profile.php">Profile</a>
      <a href="logout.php">Logout</a>
    
    <div class="language-select">
      <select>
        <option value="en">English</option>
        <option value="ar">Arabic</option>
        <option value="fr">French</option>
        <option value="de">German</option>
      </select>
    </div></div>
  </header>

  <div class="container">
    <div class="button-group">
      <a href="create_course.php">Create New Course</a>
      <a href="manage_students.php">Manage Students</a>
      <a href="reviews.php">View Course Reviews</a>
    </div>

    <h2>Your Courses</h2>
    <div class="courses-list">
      <?php if ($result->num_rows > 0) { ?>
        <?php while ($course = $result->fetch_assoc()) { ?>
          <div class="course-card">
            <h3><?php echo htmlspecialchars($course['title']); ?></h3>
            <p><?php echo htmlspecialchars($course['description']); ?></p>
            <a href="course_details_instructor.php?course_id=<?php echo $course['id']; ?>">View Details</a>
            <a href="course_messages.php?course_id=<?php echo $course['id']; ?>">Messages</a>
          </div>
        <?php } ?>
      <?php } else { ?>
        <p>No courses created yet. Start by creating your first course!</p>
      <?php } ?>
    </div>
  </div>

  <footer>
    <p>&copy; 2025 Major Quest. All rights reserved.</p>
  </footer>
</body>
</html>
