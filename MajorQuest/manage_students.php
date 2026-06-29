<?php
session_start();
include 'db.php'; 

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'instructor') {
    header('Location: login.php');
    exit();
}

$instructor_id = $_SESSION['user_id'];

$sql_courses = "SELECT id, title FROM courses WHERE instructor_id = $instructor_id";
$result_courses = $conn->query($sql_courses);

$students_sql = "
    SELECT 
        users.id AS student_id, 
        users.name AS student_name, 
        courses.title AS course_title, 
        student_courses.course_id 
    FROM student_courses
    JOIN users ON student_courses.student_id = users.id
    JOIN courses ON student_courses.course_id = courses.id
    WHERE courses.instructor_id = $instructor_id AND users.role = 'student'";
$students_result = $conn->query($students_sql);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['remove_student'])) {
    $student_id = $_POST['student_id'];
    $course_id = $_POST['course_id'];

    $remove_sql = "DELETE FROM student_courses WHERE student_id = $student_id AND course_id = $course_id";
    if ($conn->query($remove_sql)) {
        echo "<script>alert('Student removed successfully!'); window.location.href = 'manage_students.php';</script>";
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
  <title>Manage Students</title>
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
    <h1>Manage Students</h1>
  </header>
  <div class="container">
    <h2>Students Enrolled in Your Courses</h2>
    <table>
      <thead>
        <tr>
          <th>Student Name</th>
          <th>Course</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($student = $students_result->fetch_assoc()) { ?>
          <tr>
            <td><?php echo htmlspecialchars($student['student_name']); ?></td>
            <td><?php echo htmlspecialchars($student['course_title']); ?></td>
            <td>
              <form method="POST" action="manage_students.php" style="display: inline;">
                <input type="hidden" name="student_id" value="<?php echo $student['student_id']; ?>">
                <input type="hidden" name="course_id" value="<?php echo $student['course_id']; ?>">
                <button type="submit" name="remove_student" class="btn">Remove</button>
              </form>
            </td>
          </tr>
        <?php } ?>
      </tbody>
    </table>
    <div class="back-link">
      <a href="instructor_dashboard.php">Back to Dashboard</a>
    </div>
  </div>
</body>
</html>
