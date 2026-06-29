<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$course_id = isset($_GET['course_id']) ? intval($_GET['course_id']) : 0;
$user_id = $_SESSION['user_id'];

$check_sql = "SELECT * FROM payments 
              WHERE user_id = ? 
              AND (subscription_status = 'active' OR trial_end_date >= CURDATE())";
$check_stmt = $conn->prepare($check_sql);
$check_stmt->bind_param("i", $user_id);
$check_stmt->execute();
$check_result = $check_stmt->get_result();

if ($check_result->num_rows > 0) {
    echo "<script>alert('You are already enrolled in a course or have an active subscription!'); window.location.href='my_courses.php';</script>";
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $payment_method = isset($_POST['payment_method']) ? $conn->real_escape_string($_POST['payment_method']) : '';
    $trial_end_date = date('Y-m-d', strtotime('+1 month'));

    $insert_payment_sql = "INSERT INTO payments (user_id, course_id, payment_method, trial_start_date, trial_end_date, subscription_status) 
                           VALUES (?, ?, ?, CURDATE(), ?, 'inactive')";
    $insert_payment_stmt = $conn->prepare($insert_payment_sql);
    $insert_payment_stmt->bind_param("iiss", $user_id, $course_id, $payment_method, $trial_end_date);

    if ($insert_payment_stmt->execute()) {
        $enroll_sql = "INSERT INTO student_courses (student_id, course_id) VALUES (?, ?)";
        $enroll_stmt = $conn->prepare($enroll_sql);
        $enroll_stmt->bind_param("ii", $user_id, $course_id);

        if ($enroll_stmt->execute()) {
            echo "<script>alert('You are now enrolled with a 1-month free trial!'); window.location.href='my_courses.php';</script>";
        } else {
            echo "Error enrolling in course: " . $conn->error;
        }
    } else {
        echo "Error saving payment details: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Enroll in Course</title>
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
      max-width: 600px;
      margin: 50px auto;
      padding: 20px;
      background: white;
      border-radius: 10px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    h1 {
      text-align: center;
      color: #0056b3;
      font-size: 2rem;
    }

    .form-group {
      margin-top: 20px;
    }

    .form-group label {
      font-weight: bold;
    }

    .form-group select {
      width: 100%;
      padding: 10px;
      border-radius: 8px;
      border: 1px solid #ddd;
      margin-top: 5px;
    }

    button {
      margin-top: 20px;
      width: 100%;
      padding: 10px;
      background-color: #ffc107;
      color: #333;
      font-weight: bold;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }

    button:hover {
      background-color: #e0a800;
    }

    p {
      text-align: center;
      margin-top: 10px;
    }
  </style>
</head>
<body>
  <div class="container">
    <h1>Enroll in Course</h1>
    <form method="POST" action="">
      <div class="form-group">
        <label for="payment_method">Choose Payment Method:</label>
        <select id="payment_method" name="payment_method" required>
          <option value="credit_card">Credit Card</option>
          <option value="paypal">PayPal</option>
          <option value="bank_transfer">Bank Transfer</option>
          <option value="free_trial">Free Trial</option>
        </select>
      </div>
      <button type="submit">Start Free Trial and Enroll</button>
    </form>
    <p>Note: You will not be charged until your 1-month free trial ends.</p>
  </div>
</body>
</html>
