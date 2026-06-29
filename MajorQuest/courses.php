<?php
session_start();
include 'db.php'; 

$search = isset($_GET['search']) ? $_GET['search'] : '';

$sql = "SELECT * FROM courses WHERE title LIKE '%$search%' AND status = 'approved'";
$result = $conn->query($sql);

$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Available Courses</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
  <style>
    body {
      margin: 0;
      padding: 0;
      font-family: 'Poppins', sans-serif;
      background-color: #f4f6f9;
      color: #333;
      padding-bottom: 40px;
    }

    .container {
      max-width: 1200px;
      margin: 20px auto;
      padding: 20px;
      padding-bottom: 60px;
    }

    footer {
      text-align: center;
      padding: 10px;
      background-color: #00274d;
      color: white;
      position: fixed;
      bottom: 0;
      width: 100%;
    }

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

    .search-container {
      display: flex;
      justify-content: space-between;
      margin-bottom: 20px;
    }

    .search-container input[type="text"] {
      width: 70%;
      padding: 10px;
      border: 1px solid #ddd;
      border-radius: 5px;
    }

    .search-container button {
      background-color: #ffc107;
      color: #333;
      padding: 10px 20px;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      transition: background-color 0.3s;
    }

    .search-container button:hover {
      background-color: #e0a800;
      color: white;
    }

    .courses-list {
      display: flex;
      flex-wrap: wrap;
      gap: 20px;
    }

    .course-card {
      background-color: white;
      border: 1px solid #ddd;
      border-radius: 8px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
      padding: 15px;
      width: calc(33.333% - 20px);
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

    .course-card .btn {
      display: inline-block;
      background-color: #ffc107;
      color: #333;
      padding: 10px 15px;
      border-radius: 5px;
      text-decoration: none;
      font-size: 0.9rem;
      transition: background-color 0.3s, color 0.3s;
    }

    .course-card .btn:hover {
      background-color: #e0a800;
      color: white;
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
    <h1>Available Courses</h1>
  </header>

  <nav>
    <a href="student_dashboard.php">Home</a>
    <a href="profile.php">View Profile</a>
    <a href="courses.php">Courses</a>
    <a href="my_courses.php">My Courses</a>
    <a href="logout.php">Log Out</a>
  </nav>

  <div class="container">
    <div class="search-container">
      <form method="GET" action="courses.php">
        <input type="text" name="search" placeholder="Search courses..." value="<?php echo htmlspecialchars($search); ?>">
        <button type="submit">Search</button>
      </form>
    </div>
    <div class="courses-list">
      <?php if ($result->num_rows > 0) { ?>
        <?php while ($course = $result->fetch_assoc()) { ?>
          <div class="course-card">
            <h3><?php echo htmlspecialchars($course['title']); ?></h3>
            <p><?php echo htmlspecialchars($course['description']); ?></p>
            <a href="<?php 
              if ($user_id) {
                  $check_enrollment_sql = "SELECT * FROM student_courses WHERE student_id = $user_id AND course_id = " . $course['id'];
                  $enrollment_result = $conn->query($check_enrollment_sql);

                  if ($enrollment_result->num_rows > 0) {
                      echo "student_details.php?course_id=" . $course['id'];  
                  } else {
                      echo "course_details.php?course_id=" . $course['id'];  
                  }
              } else {
                  echo "course_details.php?course_id=" . $course['id'];  
              }
            ?>" class="btn">View Details</a>
          </div>
        <?php } ?>
      <?php } else { ?>
        <p>No courses found.</p>
      <?php } ?>
    </div>
  </div>

  <footer>
    <p>&copy; 2025 Major Quest. All rights reserved.</p>
  </footer>

</body>
</html>
