<?php
session_start();
include 'db.php'; 

$sql_courses = "SELECT * FROM courses WHERE status = 'approved'";
$courses_result = $conn->query($sql_courses);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Welcome to Major Quest</title>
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
      padding: 20px 0;
      text-align: center;
      color: white;
    }

    header h1 {
      margin: 0;
      font-size: 2rem;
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

    .container {
      max-width: 1000px;
      margin: 40px auto;
      padding: 20px;
      background: white;
      border-radius: 10px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .section {
      margin-bottom: 40px;
    }

    .section h2 {
      color: #0056b3;
      font-size: 1.5rem;
      margin-bottom: 10px;
    }

    .section p {
      font-size: 1rem;
      line-height: 1.6;
    }

    .courses-list {
      display: flex;
      flex-wrap: wrap;
      gap: 20px;
      justify-content: space-between;
    }

    .course-card {
      background-color: white;
      border: 1px solid #ddd;
      border-radius: 8px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
      padding: 15px;
      width: calc(33.333% - 20px);
      box-sizing: border-box;
      transition: transform 0.3s ease;
    }

    .course-card:hover {
      transform: scale(1.05);
    }

    .course-card h3 {
      font-size: 1.2rem;
      color: #0056b3;
      margin-bottom: 10px;
    }

    .course-card p {
      font-size: 1rem;
      margin-bottom: 10px;
    }

    .course-card a {
      text-decoration: none;
      background-color: #ffc107;
      color: #333;
      padding: 8px 15px;
      border-radius: 5px;
      font-size: 1rem;
      font-weight: bold;
      display: inline-block;
      transition: background-color 0.3s ease;
    }

    .course-card a:hover {
      background-color: #e0a800;
      color: white;
    }

    footer {
      text-align: center;
      padding: 10px;
      background-color: #00274d;
      color: white;
      margin-top: 40px;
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
    <h1>Welcome to Major Quest</h1>
  </header>

  <nav>
    <a href="public_page.php">Home</a>
    <a href="login.php">Log In</a>
    <a href="signup.php">Sign Up</a>
    <a href="contact_us.php">Contact Us</a>
  </nav>

  <div class="container">
    <div class="section">
      <h2>What is Major Quest?</h2>
      <p>Major Quest is a platform designed to help students discover their interests, explore various fields of study, and make informed decisions about their academic future. Whether you're considering business, technology, arts, or science, Major Quest is here to guide you every step of the way.</p>
    </div>

    <div class="section">
      <h2>Why Choose Major Quest?</h2>
      <p>We offer interactive courses, hands-on experiences, and community support to ensure you find the path that's right for you. With Major Quest, you can:</p>
      <ul>
        <li>Explore a variety of academic fields</li>
        <li>Gain insights into different majors</li>
        <li>Connect with like-minded individuals</li>
        <li>Prepare for a successful university experience</li>
      </ul>
    </div>

    <div class="section">
      <h2>Courses</h2>
      <div class="courses-list">
        <?php if ($courses_result->num_rows > 0) { ?>
          <?php while ($course = $courses_result->fetch_assoc()) { ?>
            <div class="course-card">
              <h3><?php echo htmlspecialchars($course['title']); ?></h3>
              <p><?php echo htmlspecialchars($course['description']); ?></p>
              <a href="course_details.php?course_id=<?php echo $course['id']; ?>">View Details</a>
            </div>
          <?php } ?>
        <?php } else { ?>
          <p>No courses available at the moment.</p>
        <?php } ?>
      </div>
    </div>

  </div>

  <footer>
    <p>&copy; 2025 Major Quest. All rights reserved.</p>
  </footer>

</body>
</html>
