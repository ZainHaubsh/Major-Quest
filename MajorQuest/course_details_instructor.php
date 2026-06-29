<?php
session_start();
include 'db.php'; 

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'instructor') {
    header('Location: login.php');
    exit();
}

$course_id = isset($_GET['course_id']) ? intval($_GET['course_id']) : 0;

$course_sql = "SELECT courses.title, courses.description, courses.syllabus,
                      COALESCE(AVG(course_reviews.rating), 0) AS avg_rating,
                      COUNT(course_reviews.id) AS review_count, courses.syllabus_file
               FROM courses
               LEFT JOIN course_reviews ON courses.id = course_reviews.course_id
               WHERE courses.id = $course_id
               GROUP BY courses.id";

$course_result = $conn->query($course_sql);
$course = $course_result->fetch_assoc();

if (!$course) {
    die("Course not found.");
}

$reviews_sql = "SELECT course_reviews.rating, course_reviews.comment, users.name AS reviewer_name
                FROM course_reviews
                JOIN users ON course_reviews.user_id = users.id
                WHERE course_reviews.course_id = $course_id";
$reviews_result = $conn->query($reviews_sql);

$students_sql = "SELECT users.name AS student_name, users.email AS student_email
                 FROM student_courses
                 JOIN users ON student_courses.student_id = users.id
                 WHERE student_courses.course_id = $course_id";
$students_result = $conn->query($students_sql);

$assignments_sql = "SELECT * FROM course_assignments WHERE course_id = $course_id";
$assignments_result = $conn->query($assignments_sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo htmlspecialchars($course['title']); ?> - Instructor Details</title>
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
      max-width: 1200px;
      margin: 20px auto;
      padding: 20px;
      background: white;
      border-radius: 10px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .course-header {
      text-align: center;
    }

    .course-header h1 {
      margin: 0;
      font-size: 2.5rem;
      color: #0056b3;
    }

    .course-header p {
      font-size: 1.1rem;
      margin: 10px 0;
    }

    .rating {
      color: #ffc107;
      font-size: 1.2rem;
      margin-bottom: 15px;
    }

    .syllabus {
      margin-top: 30px;
    }

    .syllabus h2 {
      font-size: 1.5rem;
      color: #333;
      border-left: 5px solid #ffc107;
      padding-left: 10px;
    }

    .reviews {
      margin-top: 30px;
    }

    .review-card {
      background-color: #fff8e1;
      padding: 15px;
      border-radius: 8px;
      margin-bottom: 10px;
      box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .review-card strong {
      color: #0056b3;
    }

    .students {
      margin-top: 30px;
    }

    .students h2 {
      font-size: 1.5rem;
      color: #333;
      border-left: 5px solid #ffc107;
      padding-left: 10px;
    }

    .students table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 10px;
    }

    .students th, .students td {
      padding: 10px;
      text-align: left;
      border-bottom: 1px solid #ddd;
    }

    .assignments {
      margin-top: 30px;
    }

    .assignments h2 {
      font-size: 1.5rem;
      color: #333;
      border-left: 5px solid #ffc107;
      padding-left: 10px;
    }

    .assignments table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 10px;
    }

    .assignments th, .assignments td {
      padding: 10px;
      text-align: left;
      border-bottom: 1px solid #ddd;
    }

    .enroll-btn, .back-btn {
      display: block;
      text-align: center;
      margin: 20px 0;
      background-color: #ffc107;
      color: #333;
      padding: 15px 30px;
      border-radius: 8px;
      text-decoration: none;
      font-size: 1.2rem;
      font-weight: bold;
      transition: background-color 0.3s ease;
    }

    .enroll-btn:hover, .back-btn:hover {
      background-color: #e0a800;
      color: white;
    }

    .course-actions {
      display: flex;
      justify-content: space-between;
      margin-top: 30px;
    }

    .course-actions a {
      background-color: #0056b3;
      color: white;
      padding: 10px 20px;
      border-radius: 5px;
      text-decoration: none;
      font-weight: bold;
      transition: background-color 0.3s ease;
    }

    .course-actions a:hover {
      background-color: #003d80;
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="course-header">
      <h1><?php echo htmlspecialchars($course['title']); ?></h1>
      <p><?php echo htmlspecialchars($course['description']); ?></p>
      <p class="rating">Rating: <?php echo number_format($course['avg_rating'], 1); ?> ★ (<?php echo $course['review_count']; ?> reviews)</p>
    </div>

    <a href="instructor_dashboard.php" class="back-btn">Back to Instructor Dashboard</a>

    <div class="syllabus">
      <h2>Syllabus</h2>
      <p><?php echo nl2br(htmlspecialchars($course['syllabus'])); ?></p>
      <?php if ($course['syllabus_file']) { ?>
        <a href="uploads/syllabi/<?php echo $course['syllabus_file']; ?>" target="_blank">Download Syllabus</a>
      <?php } ?>
    </div>

    <div class="students">
      <h2>Enrolled Students</h2>
      <table>
        <thead>
          <tr>
            <th>Student Name</th>
            <th>Email</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($student = $students_result->fetch_assoc()) { ?>
            <tr>
              <td><?php echo htmlspecialchars($student['student_name']); ?></td>
              <td><?php echo htmlspecialchars($student['student_email']); ?></td>
            </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>

<div class="reviews">
  <h2>Student Reviews</h2>
  <?php while ($review = $reviews_result->fetch_assoc()) { ?>
    <div class="review-card">
      <strong><?php echo htmlspecialchars($review['reviewer_name']); ?></strong>
      <p>Rating: <?php echo $review['rating']; ?> ★</p>
      <p><?php echo htmlspecialchars($review['comment']); ?></p> <!-- Change review to comment -->
    </div>
  <?php } ?>
</div>

    <div class="assignments">
      <h2>Assignments</h2>
      <table>
        <thead>
          <tr>
            <th>Title</th>
            <th>Description</th>
            <th>Deadline</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($assignment = $assignments_result->fetch_assoc()) { ?>
            <tr>
              <td><?php echo htmlspecialchars($assignment['title']); ?></td>
              <td><?php echo htmlspecialchars($assignment['description']); ?></td>
              <td><?php echo htmlspecialchars($assignment['due_date']); ?></td>
            </tr>
          <?php } ?>
        </tbody>
      </table>
      <div class="course-actions">
        <a href="add_homework.php?course_id=<?php echo $course_id; ?>">Add Homework</a>
        <a href="add_quiz.php?course_id=<?php echo $course_id; ?>">Add Quiz</a>
      </div>
    </div>

    <div class="course-actions">
      <a href="edit_course.php?course_id=<?php echo $course_id; ?>">Edit Course</a>
      <a href="delete_course.php?course_id=<?php echo $course_id; ?>" onclick="return confirm('Are you sure you want to delete this course?')">Delete Course</a>
    </div>

  </div>
</body>
</html>
