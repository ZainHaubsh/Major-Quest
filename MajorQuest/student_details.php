<?php
session_start();
include 'db.php'; 

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$course_id = isset($_GET['course_id']) ? intval($_GET['course_id']) : 0;
$user_id = $_SESSION['user_id'];

$enrolled_sql = "SELECT * FROM student_courses WHERE student_id = $user_id AND course_id = $course_id";
$enrolled_result = $conn->query($enrolled_sql);
if ($enrolled_result->num_rows === 0) {
    die("You are not enrolled in this course.");
}

$course_sql = "SELECT courses.title, courses.description, courses.syllabus, courses.duration, courses.syllabus_file, courses.progress AS course_progress,
               student_courses.progress AS student_progress
               FROM courses
               LEFT JOIN student_courses ON student_courses.course_id = courses.id AND student_courses.student_id = $user_id
               WHERE courses.id = $course_id";
$course_result = $conn->query($course_sql);
$course = $course_result->fetch_assoc();

if (!$course) {
    die("Course not found.");
}

$documents_sql = "SELECT * FROM course_documents WHERE course_id = $course_id";
$tests_sql = "SELECT * FROM course_tests WHERE course_id = $course_id";
$assignments_sql = "SELECT * FROM course_assignments WHERE course_id = $course_id";

$documents_result = $conn->query($documents_sql);
$tests_result = $conn->query($tests_sql);
$assignments_result = $conn->query($assignments_sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo htmlspecialchars($course['title']); ?> - Details</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      margin: 0;
      padding: 0;
      background-color: #f4f6f9;
      color: #333;
    }

    header, footer {
      background-color: #0056b3;
      color: white;
      text-align: center;
      padding: 20px 0;
    }

    header h1, footer p {
      margin: 0;
    }

    .container {
      max-width: 1000px;
      margin: 20px auto;
      padding: 20px;
      background: white;
      border-radius: 10px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    h2 {
      font-size: 1.5rem;
      color: #0056b3;
      border-bottom: 2px solid #0056b3;
      padding-bottom: 5px;
    }

    .section {
      margin-top: 20px;
    }

    .section p {
      font-size: 1rem;
      color: #333;
      margin: 10px 0;
    }

    .progress-bar-container {
      margin: 20px 0;
    }

    .progress-bar {
      width: 100%;
      background-color: #ddd;
      border-radius: 5px;
      overflow: hidden;
    }

    .progress-bar div {
      height: 20px;
      text-align: center;
      line-height: 20px;
      color: white;
    }

    .back-btn {
      display: inline-block;
      margin-bottom: 20px;
      padding: 10px 20px;
      background-color: #ffc107;
      color: white;
      text-decoration: none;
      font-weight: bold;
      border-radius: 5px;
      transition: background-color 0.3s ease;
    }

    .back-btn:hover {
      background-color: #e0a800;
    }

    .btn {
      background-color: #0056b3;
      color: white;
      padding: 10px 20px;
      text-decoration: none;
      font-weight: bold;
      border-radius: 5px;
      transition: background-color 0.3s ease;
    }

    .btn:hover {
      background-color: #003d80;
    }

    footer {
      text-align: center;
      padding: 10px;
      background-color: #0056b3;
      color: white;
      margin-top: 20px;
    }
  </style>
</head>
<body>
  <header>
    <h1>Course Details</h1>
  </header>

  <div class="container">
    <a href="javascript:history.back()" class="back-btn">Back to Courses</a>

    <h1><?php echo htmlspecialchars($course['title']); ?></h1>
    <p><?php echo htmlspecialchars($course['description']); ?></p>

    <h2>Your Progress</h2>
    <div class="progress-bar-container">
      <div class="progress-bar">
        <div style="width: <?php echo number_format($course['student_progress'], 2); ?>%; background-color: #4caf50;">
          <?php echo number_format($course['student_progress'], 2); ?>%
        </div>
      </div>
      <p>Overall Course Progress: <?php echo number_format($course['course_progress'], 2); ?>%</p>
    </div>

    <h2>Duration: <?php echo htmlspecialchars($course['duration']); ?> hours</h2>

    <h2>Syllabus</h2>
    <p><?php echo nl2br(htmlspecialchars($course['syllabus'])); ?></p>

    <?php if ($course['syllabus_file']) { ?>
      <a href="uploads/<?php echo htmlspecialchars($course['syllabus_file']); ?>" download>Download Syllabus</a>
    <?php } ?>

    <div class="section">
      <h2>Documents</h2>
      <?php if ($documents_result->num_rows > 0) { ?>
        <?php while ($doc = $documents_result->fetch_assoc()) { ?>
          <p>
            <a href="uploads/<?php echo htmlspecialchars($doc['file']); ?>" download>
              <?php echo htmlspecialchars($doc['title']); ?>
            </a>
          </p>
        <?php } ?>
      <?php } else { ?>
        <p>No documents available for this course.</p>
      <?php } ?>
    </div>

    <div class="section">
      <h2>Quizzes</h2>
      <?php if ($tests_result->num_rows > 0) { ?>
        <?php while ($test = $tests_result->fetch_assoc()) { ?>
          <p>
            <?php echo htmlspecialchars($test['title']); ?>: 
            <a href="test.php?test_id=<?php echo $test['id']; ?>" class="btn">Take Quiz</a>
          </p>
        <?php } ?>
      <?php } else { ?>
        <p>No quizzes available for this course.</p>
      <?php } ?>
    </div>

    <div class="section">
      <h2>Assignments</h2>
      <?php if ($assignments_result->num_rows > 0) { ?>
        <?php while ($assignment = $assignments_result->fetch_assoc()) { ?>
          <p>
            <?php echo htmlspecialchars($assignment['title']); ?>: 
            <a href="assignments/<?php echo htmlspecialchars($assignment['file']); ?>" class="btn" download>
              Download Assignment
            </a>
          </p>
        <?php } ?>
      <?php } else { ?>
        <p>No assignments available for this course.</p>
      <?php } ?>
    </div>
  </div>

  <footer>
    <p>&copy; 2025 Major Quest. All rights reserved.</p>
  </footer>
</body>
</html>
