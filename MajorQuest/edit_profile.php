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

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $password = !empty($_POST['password']) ? password_hash($_POST['password'], PASSWORD_DEFAULT) : null;

    $update_sql = "UPDATE users SET name = '$name', email = '$email'";
    if ($password) {
        $update_sql .= ", password = '$password'";
    }
    $update_sql .= " WHERE id = $user_id";

    if ($conn->query($update_sql)) {
        echo "<script>alert('Profile updated successfully!'); window.location.href = 'profile.php';</script>";
    } else {
        echo "<script>alert('Error updating profile: " . $conn->error . "');</script>";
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

    form {
      margin: 0;
    }

    label {
      display: block;
      margin: 10px 0 5px;
      font-weight: bold;
    }

    input {
      width: 100%;
      padding: 10px;
      margin-bottom: 15px;
      border-radius: 5px;
      border: 1px solid #ddd;
    }

    .btn-container {
      text-align: center;
    }

    .btn {
      display: inline-block;
      background-color: #ffc107;
      color: #333;
      padding: 10px 20px;
      border-radius: 5px;
      text-decoration: none;
      font-size: 1rem;
      font-weight: bold;
      margin: 5px;
      transition: background 0.3s ease, color 0.3s ease;
      border: none;
      cursor: pointer;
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
    <h1>Edit Profile</h1>
  </header>
  <nav>
    <a href="student_dashboard.php">Home</a>
    <a href="profile.php">View Profile</a>
    <a href="courses.php">Courses</a>
    <a href="my_courses.php">My Courses</a>
    <a href="logout.php">Log Out</a>
  </nav>
  <div class="container">
    <form method="POST" action="edit_profile.php">
      <label for="name">Name:</label>
      <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" required>

      <label for="email">Email:</label>
      <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>

      <label for="password">Password (leave blank to keep current):</label>
      <input type="password" id="password" name="password">

      <div class="btn-container">
        <button type="submit" class="btn">Save Changes</button>
        <a href="profile.php" class="btn">Cancel</a>
      </div>
    </form>
  </div>
  <footer>
    <p>&copy; 2025 Major Quest. All rights reserved.</p>
  </footer>
</body>
</html>
