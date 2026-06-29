<?php
session_start();
include 'db.php'; 

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit();
}

$user_count = $conn->query("SELECT COUNT(*) AS count FROM users")->fetch_assoc()['count'];
$course_count = $conn->query("SELECT COUNT(*) AS count FROM courses")->fetch_assoc()['count'];
$review_count = $conn->query("SELECT COUNT(*) AS count FROM course_reviews")->fetch_assoc()['count'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f4f6f9;
      margin: 0;
      padding: 0;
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
    }

    .container {
      max-width: 1200px;
      margin: 20px auto;
      padding: 20px;
    }

    .card-container {
      display: flex;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 20px;
    }

    .card {
      flex: 1;
      background: white;
      border-radius: 10px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
      padding: 20px;
      text-align: center;
      min-width: 200px;
    }

    .card h2 {
      margin: 0;
      color: #0056b3;
      font-size: 1.5rem;
    }

    .card p {
      font-size: 1.2rem;
      margin: 10px 0;
    }

    .button-group {
      margin-top: 20px;
      display: flex;
      justify-content: center;
      gap: 15px;
    }

    .btn {
      text-decoration: none;
      padding: 10px 20px;
      background-color: #ffc107;
      color: #333;
      border-radius: 5px;
      font-weight: bold;
      transition: background-color 0.3s ease;
    }

    .btn:hover {
      background-color: #e0a800;
      color: white;
    }

    footer {
      text-align: center;
      padding: 10px;
      background-color: #00274d;
      color: white;
      margin-top: 20px;
    }
  </style>
</head>
<body>
  <header>
    <h1>Admin Dashboard</h1>
    <div class="language-select">
      <select>
        <option value="en">English</option>
        <option value="ar">Arabic</option>
        <option value="fr">French</option>
        <option value="de">German</option>
      </select>
    </div>
  </header>

  <div class="container">
    <div class="card-container">
      <div class="card">
        <h2>Total Users</h2>
        <p><?php echo $user_count; ?></p>
      </div>
      <div class="card">
        <h2>Total Courses</h2>
        <p><?php echo $course_count; ?></p>
      </div>
      <div class="card">
        <h2>Total Reviews</h2>
        <p><?php echo $review_count; ?></p>
      </div>
    </div>
    <div class="button-group">
      <a href="manage_users.php" class="btn">Manage Users</a>
      <a href="manage_courses.php" class="btn">Manage Courses</a>
      <a href="manage_reviews.php" class="btn">Manage Reviews</a>
      <a href="manage_students_in_courses.php" class="btn">Manage Course Enrollments</a> 
      <a href="admin_overview.php" class="btn">Admin Overview</a> 
      <a href="logout.php" class="btn">Logout</a>
    </div>
  </div>

  <footer>
    <p>&copy; 2025 Major Quest. All rights reserved.</p>
  </footer>
</body>
</html>
