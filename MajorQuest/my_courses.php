<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT 
            courses.id, 
            courses.title, 
            courses.description, 
            COALESCE(AVG(course_reviews.rating), 0) AS avg_rating,
            COUNT(course_reviews.id) AS review_count
        FROM student_courses
        JOIN courses ON student_courses.course_id = courses.id
        LEFT JOIN course_reviews ON courses.id = course_reviews.course_id
        WHERE student_courses.student_id = $user_id
        GROUP BY courses.id";

$result = $conn->query($sql);

if (!$result) {
    die("Error fetching data: " . $conn->error);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Courses</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
  <style>

    header {
      background-color: #00274d;
      padding: 20px 0;
      text-align: center;
      color: white;
    }

    header h1 {
      margin: 0;
      font-size: 1.8rem;
    }

    nav {
      background-color: #0056b3;
      text-align: center;
      padding: 10px 0;
    }

    nav a {
      color: white;
      text-decoration: none;
      font-size: 1rem;
      margin: 0 15px;
    }

    nav a:hover {
      text-decoration: underline;
    }


    .courses-list {
      display: flex;
      flex-wrap: wrap;
      gap: 20px;
    }

    .course-card {
      background-color: #ffffff;
      border: 1px solid #ddd;
      border-radius: 8px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
      padding: 15px;
      width: calc(33.333% - 20px);
      box-sizing: border-box;
      transition: transform 0.3s, box-shadow 0.3s;
    }

    .course-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 6px 12px rgba(0, 0, 0, 0.2);
    }

    .course-card h3 {
      margin: 0 0 10px;
      font-size: 1.2rem;
      color: #0056b3;
    }

    .course-card p {
      font-size: 1rem;
      margin: 0 0 10px;
      color: #555;
    }

    .rating {
      color: #ffc107;
      font-size: 1rem;
      margin-bottom: 10px;
    }

    .review-count {
      font-size: 0.9rem;
      color: #555;
    }

    .details-btn {
      display: block;
      text-align: center;
      margin-top: 10px;
      background-color: #0056b3;
      color: white;
      padding: 10px 15px;
      border-radius: 8px;
      text-decoration: none;
      font-size: 1rem;
      font-weight: bold;
      transition: background-color 0.3s ease;
    }

    .details-btn:hover {
      background-color: #003d80;
    }
    body {
  margin: 0;
  padding: 0;
  font-family: 'Poppins', sans-serif;
  background-color: #f4f6f9;
  color: #333;
  display: flex;
  flex-direction: column;
  min-height: 100vh;
}

.container {
  max-width: 1200px;
  margin: 20px auto;
  padding: 20px;
  padding-bottom: 60px; 
  flex-grow: 1; 
}

footer {
  text-align: center;
  padding: 10px;
  background-color: #00274d;
  color: white;
  width: 100%;
}


    @media (max-width: 768px) {
      .course-card {
        width: calc(50% - 20px);
      }
    }

    @media (max-width: 480px) {
      .course-card {
        width: 100%;
      }
    }
  </style>
</head>
<body>
  <header>
    <h1>My Courses</h1>
  </header>

  <nav>
    <a href="student_dashboard.php">Home</a>
    <a href="profile.php">View Profile</a>
    <a href="courses.php">Courses</a>
    <a href="my_courses.php">My Courses</a>
    <a href="logout.php">Log Out</a>
  </nav>

  <div class="container">
    <div class="courses-list">
      <?php if ($result->num_rows > 0) { ?>
        <?php while ($course = $result->fetch_assoc()) { ?>
          <div class="course-card">
            <h3><?php echo htmlspecialchars($course['title']); ?></h3>
            <p><?php echo htmlspecialchars($course['description']); ?></p>
            <div class="rating">
              <strong>Rating:</strong> 
              <?php echo number_format($course['avg_rating'], 1); ?> ★
            </div>
            <div class="review-count">
              <?php echo $course['review_count']; ?> review(s)
            </div>
            <a href="student_details.php?course_id=<?php echo $course['id']; ?>" class="details-btn">View Details</a>
          </div>
        <?php } ?>
      <?php } else { ?>
        <p>No courses enrolled yet.</p>
      <?php } ?>
    </div>
  </div>

  <footer>
    <p>&copy; 2025 Major Quest. All rights reserved.</p>
  </footer>
</body>
</html>
