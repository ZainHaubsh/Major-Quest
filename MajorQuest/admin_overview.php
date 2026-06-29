<?php
session_start();
include 'db.php'; 

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit();
}

$recent_activity_query = "SELECT user_id, activity_type, timestamp FROM user_activity ORDER BY timestamp DESC LIMIT 5";
$recent_activity = $conn->query($recent_activity_query);

if (!$recent_activity) {
    die("Error in query (recent activity): " . $conn->error);
}

$course_engagement_query = "SELECT course_id, COUNT(*) AS enrollments, AVG(progress) AS avg_progress FROM student_courses GROUP BY course_id";
$course_engagement = $conn->query($course_engagement_query);

if (!$course_engagement) {
    die("Error in query (course engagement): " . $conn->error);
}

$platform_usage_query = "SELECT COUNT(*) AS page_views FROM platform_usage_logs WHERE DATE(visit_time) = CURDATE()";
$platform_usage_result = $conn->query($platform_usage_query);

if (!$platform_usage_result) {
    die("Error in query (platform usage): " . $conn->error);
}

$platform_usage = $platform_usage_result->fetch_assoc()['page_views'];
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
      text-align: center;
    }

    header h1 {
      margin: 0;
      font-size: 2rem;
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

    .notification-bar {
      margin-top: 20px;
      padding: 10px;
      background-color: #28a745;
      color: white;
      text-align: center;
      border-radius: 5px;
    }

    .language-select {
      position: absolute;
      top: 20px;
      right: 20px;
    }

    .language-select select {
      padding: 5px;
      font-size: 1rem;
      border-radius: 5px;
    }
  </style>
</head>
<body>

  <header>
    <h1>Admin Dashboard</h1>
  </header>

  <div class="container">
    <div class="card-container">
      <div class="card">
        <h2>Platform Usage (Today)</h2>
        <p><?php echo htmlspecialchars($platform_usage); ?> page views</p>
      </div>
    </div>
    
    <div class="notification-bar">
      <h3>Recent User Activity</h3>
      <ul>
        <?php if ($recent_activity->num_rows > 0) { ?>
          <?php while ($activity = $recent_activity->fetch_assoc()) { ?>
            <li><?php echo htmlspecialchars($activity['user_id']) . " performed " . htmlspecialchars($activity['activity_type']) . " at " . htmlspecialchars($activity['timestamp']); ?></li>
          <?php } ?>
        <?php } else { ?>
          <li>No recent activity found.</li>
        <?php } ?>
      </ul>
    </div>

    <div class="card-container">
      <div class="card">
        <h2>Course Engagement</h2>
        <?php if ($course_engagement->num_rows > 0) { ?>
          <?php while ($engagement = $course_engagement->fetch_assoc()) { ?>
            <p>Course ID: <?php echo htmlspecialchars($engagement['course_id']); ?></p>
            <p>Enrollments: <?php echo htmlspecialchars($engagement['enrollments']); ?></p>
            <p>Average Progress: <?php echo htmlspecialchars(number_format($engagement['avg_progress'], 2)); ?>%</p>
          <?php } ?>
        <?php } else { ?>
          <p>No course engagement data available.</p>
        <?php } ?>
      </div>
    </div>

    <div class="button-group">
      <a href="manage_users.php" class="btn">Manage Users</a>
      <a href="manage_courses.php" class="btn">Manage Courses</a>
      <a href="manage_reviews.php" class="btn">Manage Reviews</a>
      <a href="manage_students_in_courses.php" class="btn">Manage Course Enrollments</a>
      <a href="logout.php" class="btn">Logout</a>
    </div>

    <div class="language-select">
      <select>
        <option value="en">English</option>
        <option value="ar">Arabic</option>
        <option value="fr">French</option>
        <option value="de">German</option>
      </select>
    </div>
  </div>

  <footer>
    <p>&copy; 2025 Major Quest. All rights reserved.</p>
  </footer>

</body>
</html>
