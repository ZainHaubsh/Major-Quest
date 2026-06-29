<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'instructor') {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT name, email, created_at, about_me FROM users WHERE id = $user_id";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    $instructor = $result->fetch_assoc();
} else {
    die("Instructor not found.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Instructor Profile</title>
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
      max-width: 800px;
      margin: 50px auto;
      padding: 20px;
      background: white;
      border-radius: 10px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    h1 {
      text-align: center;
      color: #0056b3;
    }

    .profile-info {
      margin-top: 20px;
    }

    .profile-info p {
      font-size: 1.1rem;
      margin: 10px 0;
    }

    .btn, .back-btn {
      display: block;
      width: 100%;
      padding: 10px;
      margin-top: 20px;
      background-color: #ffc107;
      color: #333;
      text-align: center;
      text-decoration: none;
      border-radius: 8px;
      font-weight: bold;
      transition: background-color 0.3s ease;
    }

    .btn:hover, .back-btn:hover {
      background-color: #e0a800;
    }

    .back-btn {
      background-color: #0056b3;
      color: white;
    }

    .back-btn:hover {
      background-color: #003d80;
    }
  </style>
</head>
<body>
  <div class="container">
    <h1>Instructor Profile</h1>
    <div class="profile-info">
      <p><strong>Name:</strong> <?php echo htmlspecialchars($instructor['name']); ?></p>
      <p><strong>Email:</strong> <?php echo htmlspecialchars($instructor['email']); ?></p>
      <p><strong>Joined On:</strong> <?php echo htmlspecialchars($instructor['created_at']); ?></p>
      <p><strong>About Me:</strong> <?php echo htmlspecialchars($instructor['about_me'] ?? 'No description available.'); ?></p>
    </div>
    <a href="edit_instructor_profile.php" class="btn">Edit Profile</a>
    <a href="instructor_dashboard.php" class="back-btn">Back to Dashboard</a>
  </div>
</body>
</html>
