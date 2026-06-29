<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$course_id = isset($_GET['course_id']) ? intval($_GET['course_id']) : 0;

$sql = "SELECT u.id, u.name, u.role 
        FROM users u 
        JOIN student_courses sc ON u.id = sc.student_id 
        WHERE sc.course_id = $course_id
        UNION
        SELECT u.id, u.name, u.role 
        FROM users u 
        WHERE u.id = (SELECT instructor_id FROM courses WHERE id = $course_id)";
$result = $conn->query($sql);

if (!$result) {
    die("Error fetching participants: " . $conn->error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_message'])) {
    $message = $conn->real_escape_string($_POST['message']);

    while ($user = $result->fetch_assoc()) {
        if ($user['id'] != $user_id) { 
            $receiver_id = $user['id'];
            $insert_sql = "INSERT INTO messages (sender_id, receiver_id, course_id, message) 
                           VALUES ($user_id, $receiver_id, $course_id, '$message')";
            if (!$conn->query($insert_sql)) {
                die("Error inserting message: " . $conn->error);
            }
        }
    }

    header("Location: " . $_SERVER['PHP_SELF'] . "?course_id=" . $course_id);
    exit();
}

$sql_messages = "SELECT m.id, m.message, m.sent_at, u.name as sender_name, u.role as sender_role
                 FROM messages m
                 JOIN users u ON m.sender_id = u.id
                 WHERE m.course_id = $course_id
                 ORDER BY m.sent_at DESC";
$message_result = $conn->query($sql_messages);

if (!$message_result) {
    die("Error fetching messages: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Course Messages</title>
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f4f6f9;
      margin: 0;
      padding: 0;
      color: #333;
    }

    .container {
      max-width: 900px;
      margin: 20px auto;
      padding: 20px;
      background: white;
      border-radius: 10px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
      overflow: hidden;
    }

    h2 {
      text-align: center;
      color: #0056b3;
      margin-bottom: 20px;
    }

    .message-box {
      margin-bottom: 20px;
      background-color: #f9f9f9;
      border: 1px solid #ddd;
      border-radius: 8px;
      padding: 15px;
      max-height: 400px;
      overflow-y: scroll;
    }

    .message-item {
      padding: 12px;
      margin: 10px 0;
      background-color: #e9f5ff;
      border-radius: 8px;
      display: flex;
      flex-direction: column;
      gap: 5px;
    }

    .message-item .sender {
      font-weight: bold;
      font-size: 1.1rem;
    }

    .message-item .time {
      font-size: 0.9rem;
      color: #888;
    }

    .message-item p {
      margin: 0;
      font-size: 1rem;
    }

    .instructor-message {
      background-color: #ffeb3b;
      border-left: 5px solid #f57c00;
    }

    .message-form textarea {
      width: 100%;
      padding: 12px;
      margin-bottom: 15px;
      border-radius: 8px;
      border: 1px solid #ddd;
      resize: none;
      font-size: 1rem;
      color: #333;
    }

    .message-form button {
      width: 100%;
      padding: 12px;
      background-color: #ffc107;
      color: white;
      border: none;
      border-radius: 8px;
      font-weight: bold;
      cursor: pointer;
      font-size: 1rem;
      transition: background-color 0.3s ease;
    }

    .message-form button:hover {
      background-color: #e0a800;
    }

    footer {
      text-align: center;
      padding: 10px;
      background-color: #0056b3;
      color: white;
      margin-top: 20px;
    }

    @media (max-width: 768px) {
      .container {
        margin: 20px;
      }

      .message-item {
        font-size: 0.9rem;
      }
    }

    @media (max-width: 480px) {
      .container {
        padding: 15px;
      }
    }
  </style>
</head>
<body>

  <div class="container">
    <h2>Course Messages</h2>

    <div style="text-align: center;">
      <?php if ($_SESSION['role'] == 'student') { ?>
        <a href="student_dashboard.php" style="background-color: #0056b3; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; font-weight: bold;">Back to Dashboard</a>
      <?php } else if ($_SESSION['role'] == 'instructor') { ?>
        <a href="instructor_dashboard.php" style="background-color: #0056b3; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; font-weight: bold;">Back to Dashboard</a>
      <?php } ?>
    </div>

    <div class="message-box">
      <ul>
        <?php while ($message = $message_result->fetch_assoc()) { ?>
          <li class="message-item <?php echo ($message['sender_role'] == 'instructor') ? 'instructor-message' : ''; ?>">
            <div class="sender"><?php echo htmlspecialchars($message['sender_name']); ?></div>
            <div class="time"><?php echo htmlspecialchars($message['sent_at']); ?></div>
            <p><?php echo nl2br(htmlspecialchars($message['message'])); ?></p>
          </li>
        <?php } ?>
      </ul>
    </div>

    <div class="message-form">
      <form method="POST" action="">
        <textarea name="message" id="message" rows="4" placeholder="Type your message..." required></textarea>
        <button type="submit" name="send_message">Send Message</button>
      </form>
    </div>
  </div>

  <footer>
    <p>&copy; 2025 Major Quest. All rights reserved.</p>
  </footer>

</body>
</html>
