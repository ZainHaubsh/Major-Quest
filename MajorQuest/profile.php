<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$sql = "SELECT * FROM users WHERE id = $user_id";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
} else {
    echo "Error fetching user details.";
    exit();
}

$course_count = 0;
$badge_count = 0;

if ($conn->query("SHOW TABLES LIKE 'courses_student'")->num_rows > 0) {
    $course_count_sql = "SELECT COUNT(*) AS course_count FROM courses_student WHERE student_id = $user_id";
    $course_count_result = $conn->query($course_count_sql);
    if ($course_count_result) {
        $course_count = $course_count_result->fetch_assoc()['course_count'];
    }
}

if ($conn->query("SHOW TABLES LIKE 'badges'")->num_rows > 0) {
    $badge_count_sql = "SELECT COUNT(*) AS badge_count FROM badges WHERE user_id = $user_id";
    $badge_count_result = $conn->query($badge_count_sql);
    if ($badge_count_result) {
        $badge_count = $badge_count_result->fetch_assoc()['badge_count'];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>User Profile</title>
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
      padding: 20px 0;
      text-align: center;
      color: white;
    }

    header h1 {
      margin: 0;
      font-size: 1.8rem;
    }

    nav {
      background-color: #0056b3;
      text-align: center;
      padding: 10px 0;
    }

    nav a {
      color: white;
      text-decoration: none;
      font-size: 1rem;
      margin: 0 15px;
    }

    nav a:hover {
      text-decoration: underline;
    }

    .container {
      max-width: 600px;
      margin: 20px auto;
      padding: 20px;
      background: white;
      border-radius: 10px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .profile-section {
      margin: 20px 0;
    }

    .profile-section h2 {
      background-color: #0056b3;
      color: white;
      padding: 10px;
      border-radius: 5px;
      font-size: 1.5rem;
    }

    .profile-section p {
      padding: 10px;
      background-color: #f4f6f9;
      border-radius: 5px;
      margin: 10px 0;
      font-size: 1rem;
    }

    .btn-container {
      text-align: center;
      margin: 20px 0;
    }

    .btn {
      display: inline-block;
      background-color: #ffc107;
      color: #333;
      padding: 10px 20px;
      border-radius: 5px;
      text-decoration: none;
      font-size: 1rem;
      margin: 5px;
      transition: background 0.3s ease, color 0.3s ease;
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
      position: fixed;
      width: 100%;
      bottom: 0;
    }
  </style>
</head>
<body>
  <header>
    <h1>User Profile</h1>
  </header>
  <nav>
    <a href="student_dashboard.php">Home</a>
    <a href="profile.php">View Profile</a>
    <a href="courses.php">Courses</a>
    <a href="my_courses.php">My Courses</a>
    <a href="logout.php">Log Out</a>
  </nav>

  <div class="container">
    <div class="profile-section">
      <h2>Your Details</h2>
      <p><strong>Name:</strong> <?php echo htmlspecialchars($user['name']); ?></p>
      <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
      <p><strong>Role:</strong> <?php echo ucfirst($user['role']); ?></p>
    </div>
    
    <div class="profile-section">
      <h2>Your Statistics</h2>
      <p><strong>Enrolled Courses:</strong> <?php echo $course_count; ?></p>
      <p><strong>Achievements:</strong> <?php echo $badge_count; ?></p>
    </div>

    <div class="btn-container">
      <a href="edit_profile.php" class="btn">Edit Profile</a>
      <a href="badges.php" class="btn">View Badges</a>
      <a href="view_wishlist.php" class="btn">View Wish List</a>
    </div>
  </div>
  <footer>
    <p>&copy; 2025 Major Quest. All rights reserved.</p>
  </footer>
</body>
</html>
