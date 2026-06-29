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

$sql_reviews = "
    SELECT 
        course_reviews.rating, 
        course_reviews.comment, 
        users.name AS reviewer_name, 
        courses.title AS course_title 
    FROM course_reviews
    JOIN users ON course_reviews.user_id = users.id
    JOIN courses ON course_reviews.course_id = courses.id
    WHERE courses.instructor_id = $instructor_id";
$result_reviews = $conn->query($sql_reviews);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>View Course Reviews</title>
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

    .rating {
      color: #ffc107;
      font-weight: bold;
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
    <h1>Course Reviews</h1>
  </header>
  <div class="container">
    <h2>Reviews for Your Courses</h2>
    <table>
      <thead>
        <tr>
          <th>Course Title</th>
          <th>Reviewer</th>
          <th>Rating</th>
          <th>Review</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($result_reviews->num_rows > 0) { ?>
          <?php while ($review = $result_reviews->fetch_assoc()) { ?>
            <tr>
              <td><?php echo htmlspecialchars($review['course_title']); ?></td>
              <td><?php echo htmlspecialchars($review['reviewer_name']); ?></td>
              <td class="rating"><?php echo $review['rating']; ?> ★</td>
              <td><?php echo htmlspecialchars($review['comment']); ?></td>
            </tr>
          <?php } ?>
        <?php } else { ?>
          <tr>
            <td colspan="4" style="text-align: center;">No reviews yet.</td>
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
