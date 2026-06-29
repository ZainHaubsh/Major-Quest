<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit();
}

$sql_courses = "SELECT courses.id, courses.title, courses.description, courses.duration, courses.instructor_id, 
                courses.status, users.name AS instructor_name
                FROM courses
                LEFT JOIN users ON courses.instructor_id = users.id";
$result_courses = $conn->query($sql_courses);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['approve_course'])) {
    $course_id = $_POST['course_id'];
    $approve_sql = "UPDATE courses SET status = 'approved' WHERE id = $course_id";
    if ($conn->query($approve_sql)) {
        echo "<script>alert('Course approved successfully!'); window.location.href = 'manage_courses.php';</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reject_course'])) {
    $course_id = $_POST['course_id'];
    $delete_sql = "DELETE FROM courses WHERE id = $course_id";
    if ($conn->query($delete_sql)) {
        echo "<script>alert('Course rejected and removed successfully!'); window.location.href = 'manage_courses.php';</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manage Courses</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f4f6f9;
      color: #333;
      margin: 0;
      padding: 0;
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
      background: white;
      border-radius: 10px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
    }

    table th, table td {
      border: 1px solid #ddd;
      padding: 10px;
      text-align: left;
    }

    table th {
      background-color: #00274d;
      color: white;
    }

    .btn {
      background-color: #ffc107;
      color: #333;
      padding: 8px 15px;
      border: none;
      border-radius: 5px;
      font-size: 0.9rem;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }

    .btn:hover {
      background-color: #e0a800;
      color: white;
    }

    .btn.reject {
      background-color: #ff4d4d;
    }

    .btn.reject:hover {
      background-color: #cc0000;
    }

    .back-link {
      text-align: center;
      margin-top: 20px;
    }

    .back-link a {
      color: #0056b3;
      text-decoration: none;
      font-weight: bold;
    }

    .back-link a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <header>
    <h1>Manage Courses</h1>
  </header>
  <div class="container">
    <h2>Pending and Approved Courses</h2>
    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Title</th>
          <th>Description</th>
          <th>Duration (Hours)</th>
          <th>Instructor</th>
          <th>Status</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($course = $result_courses->fetch_assoc()) { ?>
          <tr>
            <td><?php echo htmlspecialchars($course['id']); ?></td>
            <td><?php echo htmlspecialchars($course['title']); ?></td>
            <td><?php echo htmlspecialchars($course['description']); ?></td>
            <td><?php echo htmlspecialchars($course['duration'] ?: 'N/A'); ?></td>
            <td><?php echo htmlspecialchars($course['instructor_name'] ?: 'Unassigned'); ?></td>
            <td><?php echo htmlspecialchars(ucfirst($course['status'])); ?></td>
            <td>
              <?php if ($course['status'] === 'pending') { ?>
                <form method="POST" style="display: inline;">
                  <input type="hidden" name="course_id" value="<?php echo $course['id']; ?>">
                  <button type="submit" name="approve_course" class="btn">Approve</button>
                </form>
                <form method="POST" style="display: inline;">
                  <input type="hidden" name="course_id" value="<?php echo $course['id']; ?>">
                  <button type="submit" name="reject_course" class="btn reject">Reject</button>
                </form>
              <?php } else { ?>
                <span style="color: green;">Approved</span>
              <?php } ?>
            </td>
          </tr>
        <?php } ?>
      </tbody>
    </table>

    <div class="back-link">
      <a href="admin_dashboard.php">Back to Dashboard</a>
    </div>
  </div>
</body>
</html>
