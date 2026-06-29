<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'instructor') {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT name, email, about_me FROM users WHERE id = $user_id";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    $instructor = $result->fetch_assoc();
} else {
    die("Instructor not found.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $about_me = $conn->real_escape_string($_POST['about_me']);

    $update_sql = "UPDATE users SET name = '$name', email = '$email', about_me = '$about_me' WHERE id = $user_id";
    if ($conn->query($update_sql)) {
        echo "<script>alert('Profile updated successfully!'); window.location.href = 'instructor_profile.php';</script>";
    } else {
        echo "Error updating profile: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Profile</title>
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

    form {
      margin-top: 20px;
    }

    label {
      display: block;
      font-weight: bold;
      margin: 10px 0 5px;
    }

    input, textarea {
      width: 100%;
      padding: 10px;
      border-radius: 5px;
      border: 1px solid #ddd;
      font-size: 1rem;
    }

    textarea {
      height: 200px; 
      resize: none; 
    }

    .btn-container {
      display: flex;
      justify-content: space-between;
      gap: 20px;
      margin-top: 20px;
    }

    .btn {
      flex: 1; 
      padding: 10px;
      background-color: #ffc107;
      color: #333;
      text-align: center;
      text-decoration: none;
      border-radius: 8px;
      font-weight: bold;
      border: none;
      cursor: pointer;
      transition: background-color 0.3s ease;
      font-size: 1rem; 
    }

    .btn:hover {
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
    <h1>Edit Profile</h1>
    <form method="POST" action="">
      <label for="name">Name</label>
      <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($instructor['name']); ?>" required>

      <label for="email">Email</label>
      <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($instructor['email']); ?>" required>

      <label for="about_me">About Me</label>
      <textarea id="about_me" name="about_me" placeholder="Write a brief description about yourself..."><?php echo htmlspecialchars($instructor['about_me'] ?? ''); ?></textarea>

      <div class="btn-container">
        <button type="submit" class="btn">Save Changes</button>
        <a href="instructor_profile.php" class="btn back-btn">Back to Profile</a>
      </div>
    </form>
  </div>
</body>
</html>
