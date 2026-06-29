<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $feedback = htmlspecialchars($_POST['feedback']);

    $sql = "INSERT INTO feedback (name, email, feedback) VALUES ('$name', '$email', '$feedback')";

    if ($conn->query($sql) === TRUE) {
        $success_message = "Thank you for your feedback!";
    } else {
        $error_message = "Error submitting feedback: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact Us - Major Quest</title>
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
      max-width: 800px;
      margin: 40px auto;
      padding: 20px;
      background-color: white;
      border-radius: 10px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .form-group {
      margin-bottom: 15px;
    }

    label {
      font-weight: bold;
      color: #333;
    }

    input[type="text"], input[type="email"], textarea {
      width: 100%;
      padding: 10px;
      margin-top: 5px;
      border-radius: 5px;
      border: 1px solid #ddd;
    }

    textarea {
      resize: vertical;
    }

    button {
      background-color: #ffc107;
      color: #333;
      padding: 10px 20px;
      border-radius: 5px;
      border: none;
      font-weight: bold;
      cursor: pointer;
      transition: background-color 0.3s;
    }

    button:hover {
      background-color: #e0a800;
      color: white;
    }

    .success-message {
      background-color: #28a745;
      color: white;
      padding: 10px;
      margin-bottom: 20px;
      border-radius: 5px;
    }

    .error-message {
      background-color: #dc3545;
      color: white;
      padding: 10px;
      margin-bottom: 20px;
      border-radius: 5px;
    }

    .back-btn {
      display: inline-block;
      padding: 10px 20px;
      background-color: #0056b3;
      color: white;
      text-decoration: none;
      font-weight: bold;
      border-radius: 5px;
      margin-bottom: 20px;
      transition: background-color 0.3s ease;
    }

    .back-btn:hover {
      background-color: #003d80;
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
    <h1>Contact Us</h1>
  </header>

  <div class="container">
    <a href="public_page.php" class="back-btn">Back to Public Page</a>

    <h2>We'd love to hear your feedback!</h2>
    <form method="POST" action="contact_us.php">
      <?php if (isset($success_message)) { ?>
        <div class="success-message"><?php echo $success_message; ?></div>
      <?php } elseif (isset($error_message)) { ?>
        <div class="error-message"><?php echo $error_message; ?></div>
      <?php } ?>

      <div class="form-group">
        <label for="name">Your Name</label>
        <input type="text" id="name" name="name" required>
      </div>

      <div class="form-group">
        <label for="email">Your Email</label>
        <input type="email" id="email" name="email" required>
      </div>

      <div class="form-group">
        <label for="feedback">Your Feedback</label>
        <textarea id="feedback" name="feedback" rows="5" required></textarea>
      </div>

      <button type="submit">Submit Feedback</button>
    </form>
  </div>

  <footer>
    <p>&copy; 2025 Major Quest. All rights reserved.</p>
  </footer>

</body>
</html>
