<?php
include 'db.php'; 
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email = '$email'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];

            switch ($user['role']) {
                case 'student':
                    header('Location: student_dashboard.php');
                    break;
                case 'instructor':
                    header('Location: instructor_dashboard.php');
                    break;
                case 'admin':
                    header('Location: admin_dashboard.php');
                    break;
                default:
                    echo "<script>alert('Role not recognized! Please contact support.'); window.history.back();</script>";
                    break;
            }
            exit();
        } else {
            echo "<script>alert('Incorrect password!'); window.history.back();</script>";
        }
    } else {
        echo "<script>alert('No account found with this email!'); window.history.back();</script>";
    }
}

if (isset($_GET['message']) && $_GET['message'] == 'login_required') { ?>
  <div style="color: red; text-align: center; font-weight: bold; margin: 10px 0;">
    Please log in first to access this feature.
  </div>
<?php } ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Major Quest Login</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
  <style>
    body, html {
      margin: 0;
      padding: 0;
      height: 100%;
      font-family: 'Poppins', sans-serif;
      background: url('background-image.jpg') no-repeat center center fixed;
      background-size: cover;
    }

    .background {
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100%;
    }

    .form-container {
      background: #ffffff;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.5);
      width: 100%;
      max-width: 400px;
      position: relative;
    }

    .close-btn {
      position: absolute;
      top: 10px;
      right: 10px;
      background: transparent;
      border: none;
      font-size: 1.2rem;
      color: #333;
      cursor: pointer;
      font-weight: bold;
    }

    .close-btn:hover {
      color: #ff0000;
    }

    h2 {
      text-align: center;
      color: #333;
    }

    label {
      font-weight: bold;
      color: #333;
      margin-top: 10px;
      display: block;
    }

    input {
      width: 100%;
      padding: 10px;
      margin-top: 5px;
      margin-bottom: 15px;
      border-radius: 8px;
      border: 1px solid #ddd;
    }

    .btn {
      width: 100%;
      background-color: #ffc107;
      color: #333;
      padding: 10px;
      border-radius: 8px;
      font-weight: bold;
      border: none;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }

    .btn:hover {
      background-color: #e0a800;
      color: white;
    }

    .links {
      text-align: center;
      margin-top: 10px;
    }

    .links a {
      color: #0056b3;
      text-decoration: none;
      font-weight: bold;
    }

    .links a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <div class="background">
    <div class="form-container">
      <button class="close-btn" onclick="window.location.href='public_page.php';">X</button>

      <form method="POST" action="login.php" id="login-form">
        <h2>Log In to Major Quest</h2>
        <label for="email">Email</label>
        <input type="email" name="email" id="email" placeholder="Enter your email" required>

        <label for="password">Password</label>
        <input type="password" name="password" id="password" placeholder="Enter your password" required>

        <button type="submit" class="btn">Log In</button>
        <div class="links">
          <a href="#" id="forgot-password">Forgot password?</a>
          <a href="signup.php" id="sign-up">Sign Up</a>
        </div>
      </form>
    </div>
  </div>
</body>
</html>    