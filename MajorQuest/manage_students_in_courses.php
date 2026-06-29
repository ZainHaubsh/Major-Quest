<?php
session_start();
include 'db.php'; 

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit();
}

$course_sql = "SELECT * FROM courses";
$course_result = $conn->query($course_sql);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['approve_enrollment'])) {
        $student_id = $_POST['student_id'];
        $course_id = $_POST['course_id'];
        $approve_sql = "UPDATE student_courses SET status = 'approved' WHERE student_id = $student_id AND course_id = $course_id";
        if ($conn->query($approve_sql)) {
            header("Location: manage_courses.php?course_id=$course_id");
            exit();
        } else {
            echo "Error approving enrollment: " . $conn->error;
        }
    }

    if (isset($_POST['deny_enrollment'])) {
        $student_id = $_POST['student_id'];
        $course_id = $_POST['course_id'];
        $deny_sql = "UPDATE student_courses SET status = 'denied' WHERE student_id = $student_id AND course_id = $course_id";
        if ($conn->query($deny_sql)) {
            header("Location: manage_courses.php?course_id=$course_id");
            exit();
        } else {
            echo "Error denying enrollment: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manage Courses - Admin Dashboard</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f4f6f9;
      margin: 0;
      padding: 0;
      color: #333;
    }

    header {
      background-color: #00274d;
      color: white;
      padding: 20px 0;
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
    }

    .course-card {
      background-color: #fff;
      border-radius: 10px;
      padding: 20px;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
      margin-bottom: 30px;
    }

    .course-card h3 {
      font-size: 1.5rem;
      color: #0056b3;
    }

    .course-card p {
      font-size: 1.1rem;
      color: #555;
      margin-top: 10px;
    }

    h4 {
      margin-top: 20px;
      font-size: 1.3rem;
      color: #333;
    }

    table {
      width: 100%;
      margin-top: 20px;
      border-collapse: collapse;
    }

    table, th, td {
      border: 1px solid #ddd;
    }

    th, td {
      padding: 12px;
      text-align: left;
    }

    th {
      background-color: #00274d;
      color: white;
    }

    td {
      background-color: #f9f9f9;
    }

    .btn {
      background-color: #ffc107;
      color: #333;
      padding: 10px 20px;
      border-radius: 5px;
      text-decoration: none;
      font-weight: bold;
      cursor: pointer;
      transition: background-color 0.3s;
    }

    .btn:hover {
      background-color: #e0a800;
      color: white;
    }

    .back-btn {
      display: inline-block;
      margin-bottom: 20px;
      padding: 10px 20px;
      background-color: #0056b3;
      color: white;
      text-decoration: none;
      font-weight: bold;
      border-radius: 5px;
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
      margin-top: 40px;
    }
  </style>
</head>
<body>
  <header>
    <h1>Admin Dashboard</h1>
  </header>

  <div class="container">
    <a href="admin_dashboard.php" class="back-btn">Back to Dashboard</a>

    <h2>Manage Course Enrollments</h2>

    <?php while ($course = $course_result->fetch_assoc()) { ?>
      <div class="course-card">
        <h3><?php echo htmlspecialchars($course['title']); ?></h3>
        <p><?php echo htmlspecialchars($course['description']); ?></p>

        <?php
        $course_id = $course['id'];
        $enrollment_sql = "SELECT u.name, u.email, sc.status, sc.student_id
                           FROM student_courses sc
                           JOIN users u ON sc.student_id = u.id
                           WHERE sc.course_id = $course_id";
        $enrollment_result = $conn->query($enrollment_sql);
        ?>

        <h4>Enrolled Students</h4>
        <table>
          <tr>
            <th>Student Name</th>
            <th>Email</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
          <?php while ($enrollment = $enrollment_result->fetch_assoc()) { ?>
            <tr>
              <td><?php echo htmlspecialchars($enrollment['name']); ?></td>
              <td><?php echo htmlspecialchars($enrollment['email']); ?></td>
              <td><?php echo htmlspecialchars($enrollment['status']); ?></td>
              <td>
                <?php if ($enrollment['status'] === 'pending') { ?>
                  <form method="POST" action="" style="display: inline;">
                    <input type="hidden" name="student_id" value="<?php echo $enrollment['student_id']; ?>">
                    <input type="hidden" name="course_id" value="<?php echo $course_id; ?>">
                    <button type="submit" name="approve_enrollment" class="btn">Approve Enrollment</button>
                  </form>
                  <form method="POST" action="" style="display: inline;">
                    <input type="hidden" name="student_id" value="<?php echo $enrollment['student_id']; ?>">
                    <input type="hidden" name="course_id" value="<?php echo $course_id; ?>">
                    <button type="submit" name="deny_enrollment" class="btn">Deny Enrollment</button>
                  </form>
                <?php } ?>
              </td>
            </tr>
          <?php } ?>
        </table>
      </div>
    <?php } ?>
  </div>

  <footer>
    <p>&copy; 2025 Major Quest. All rights reserved.</p>
  </footer>
</body>
</html>
