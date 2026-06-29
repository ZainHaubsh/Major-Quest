<?php
session_start();
include 'db.php'; 

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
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

$badges_sql = "
    SELECT badges.badge_name, badges.description, badges.image_url, user_badges.awarded_at
    FROM user_badges
    JOIN badges ON user_badges.badge_id = badges.id
    WHERE user_badges.user_id = $user_id
";
$badges_result = $conn->query($badges_sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student Achievements - Major Quest</title>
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
      text-align: center;
    }

    header h1 {
      margin: 0;
      font-size: 2rem;
    }

    .container {
      max-width: 1200px;
      margin: 40px auto;
      padding: 20px;
      background-color: white;
      border-radius: 10px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .badge-section {
      display: flex;
      flex-wrap: wrap;
      gap: 20px;
      justify-content: center;
    }

    .badge-card {
      background-color: #fff;
      border: 1px solid #ddd;
      border-radius: 8px;
      padding: 20px;
      text-align: center;
      width: 200px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
      transition: transform 0.3s ease;
    }

    .badge-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 6px 12px rgba(0, 0, 0, 0.2);
    }

    .badge-card img {
      width: 100px;
      height: 100px;
      margin-bottom: 10px;
    }

    .badge-card h3 {
      margin: 0;
      color: #0056b3;
      font-size: 1.2rem;
    }

    .badge-card p {
      font-size: 1rem;
      color: #555;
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
      margin-top: 20px;
    }

  </style>
</head>
<body>

  <header>
    <h1>Your Achievements</h1>
  </header>

  <div class="container">
    <h2>Congratulations, <?php echo htmlspecialchars($user['name']); ?>! Here are your earned badges:</h2>

    <div class="badge-section">
      <?php if ($badges_result->num_rows > 0) { ?>
        <?php while ($badge = $badges_result->fetch_assoc()) { ?>
          <div class="badge-card">
            <img src="<?php echo htmlspecialchars($badge['image_url']); ?>" alt="<?php echo htmlspecialchars($badge['badge_name']); ?> Badge">
            <h3><?php echo htmlspecialchars($badge['badge_name']); ?></h3>
            <p><?php echo htmlspecialchars($badge['description']); ?></p>
            <p>Awarded on: <?php echo htmlspecialchars($badge['awarded_at']); ?></p>
          </div>
        <?php } ?>
      <?php } else { ?>
        <p>You haven't earned any badges yet. Keep up the great work!</p>
      <?php } ?>
    </div>
    
    <div class="btn-container">
      <a href="profile.php" class="btn">Back to Profile</a>
    </div>
  </div>

  <footer>
    <p>&copy; 2025 Major Quest. All rights reserved.</p>
  </footer>

</body>
</html>
