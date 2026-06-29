<?php
session_start();
include 'db.php'; // Include the database connection

// Check if the user is logged in and is a student
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    // Redirect to login page with message
    header('Location: login.php?message=login_required');
    exit();
}

// Fetch student details from the database
$user_id = $_SESSION['user_id'];
$sql = "SELECT * FROM users WHERE id = $user_id";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
} else {
    echo "Error fetching user details.";
    exit();
}

// Fetch courses the student is enrolled in
$course_sql = "SELECT * FROM courses WHERE id IN (SELECT course_id FROM student_courses WHERE student_id = $user_id)";
$course_result = $conn->query($course_sql);

// Check if notifications are enabled for the student
$notifications_enabled = isset($user['notifications_enabled']) ? $user['notifications_enabled'] : 0;

// Handle toggling notifications
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['toggle_notifications'])) {
    $new_notification_status = $notifications_enabled == 1 ? 0 : 1;  // Toggle the current state
    $update_sql = "UPDATE users SET notifications_enabled = $new_notification_status WHERE id = $user_id";
    if ($conn->query($update_sql)) {
        $notifications_enabled = $new_notification_status;  // Update the local variable after saving to DB
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student Dashboard - Major Quest</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
  <style>
    body {
      margin: 0;
      padding: 0;
      font-family: 'Poppins', sans-serif;
      background-color: #f4f6f9;
      color: #333;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }

    header {
      background-color: #00274d;
      padding: 20px 0;
      text-align: center;
      color: white;
      position: relative;
    }

    header h1 {
      margin: 0;
      font-size: 1.8rem;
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

    .notification-toggle {
      position: absolute;
      top: 50px;
      right: 20px;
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
      max-width: 1200px;
      margin: 20px auto;
      padding: 20px;
      background: white;
      border-radius: 10px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
      flex-grow: 1;
      padding-bottom: 60px;
    }

    .welcome-section {
      text-align: center;
      margin-bottom: 40px;
    }

    .courses-section {
      display: flex;
      flex-wrap: wrap;
      gap: 20px;
    }

    .course-card {
      background-color: white;
      border: 1px solid #ddd;
      border-radius: 8px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
      padding: 20px;
      width: 30%;
      transition: transform 0.3s, box-shadow 0.3s;
    }

    .course-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 6px 12px rgba(0, 0, 0, 0.2);
    }

    .course-card h3 {
      font-size: 1.2rem;
      color: #0056b3;
      margin-bottom: 10px;
    }

    .course-card p {
      color: #555;
      margin-bottom: 10px;
    }

    .course-card .btn {
      background-color: #ffc107;
      color: #333;
      padding: 10px 20px;
      border-radius: 5px;
      text-decoration: none;
      font-size: 1rem;
      transition: background-color 0.3s;
    }

    .course-card .btn:hover {
      background-color: #e0a800;
      color: white;
    }

    footer {
      text-align: center;
      padding: 10px;
      background-color: #00274d;
      color: white;
      position: relative;
      width: 100%;
    }

    @media (max-width: 768px) {
      .course-card {
        width: 48%;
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
    <h1>Welcome to Major Quest</h1>
    <!-- Language Dropdown -->
    <div class="language-select">
      <select>
        <option value="en">English</option>
        <option value="es">Arabic</option>
        <option value="fr">French</option>
        <option value="de">German</option>
      </select>
    </div>

    <!-- Notification Toggle -->
    <div class="notification-toggle">
      <form method="POST" action="">
        <label for="notifications">Enable Notifications</label>
        <input type="checkbox" id="notifications" name="toggle_notifications" <?php echo $notifications_enabled ? 'checked' : ''; ?>>
        <button type="submit" name="toggle_notifications" style="background: none; border: none;">Toggle</button>
      </form>
    </div>
  </header>

  <nav>
    <a href="student_dashboard.php">Home</a>
    <a href="profile.php">View Profile</a>
    <a href="courses.php">Courses</a>
    <a href="my_courses.php">My Courses</a>
    <a href="logout.php">Log Out</a>
  </nav>

  <div class="container">
    <div class="welcome-section">
      <h2>Welcome back, <?php echo htmlspecialchars($user['name']); ?>!</h2>
      <p>Your email: <?php echo htmlspecialchars($user['email']); ?></p>
    </div>

    <div class="courses-section">
      <?php if ($course_result->num_rows > 0) { ?>
        <?php while ($course = $course_result->fetch_assoc()) { ?>
          <div class="course-card">
            <h3><?php echo htmlspecialchars($course['title']); ?></h3>
            <p><?php echo htmlspecialchars($course['description']); ?></p>
            <a href="<?php echo "student_details.php?course_id=" . $course['id']; ?>" class="btn">View Details</a>
            <a href="course_messages.php?course_id=<?php echo $course['id']; ?>" class="btn">Message Board</a>
          </div>
        <?php } ?>
      <?php } else { ?>
        <p>You are not enrolled in any courses yet.</p>
      <?php } ?>
    </div>
  </div>

  <footer>
    <p>&copy; 2025 Major Quest. All rights reserved.</p>
  </footer>

</body>
</html>
