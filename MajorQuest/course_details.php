<?php
session_start();
include 'db.php'; 

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (!isset($_SESSION['user_id'])) {
        header('Location: login.php?message=login_required');
        exit();
    }
}

$course_id = isset($_GET['course_id']) ? intval($_GET['course_id']) : 0;
$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;

$course_sql = "SELECT courses.title, courses.description, courses.syllabus, courses.syllabus_file, courses.duration
               FROM courses
               WHERE courses.id = $course_id";
$course_result = $conn->query($course_sql);
$course = $course_result->fetch_assoc();

if (!$course) {
    die("Course not found.");
}

$reviews_sql = "SELECT course_reviews.rating, course_reviews.comment, users.name
                FROM course_reviews
                JOIN users ON course_reviews.user_id = users.id
                WHERE course_reviews.course_id = $course_id";
$reviews_result = $conn->query($reviews_sql);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_wishlist']) && $user_id) {
    $wishlist_sql = "INSERT INTO wishlist (user_id, course_id) VALUES ($user_id, $course_id)";
    if ($conn->query($wishlist_sql)) {
        echo "<script>alert('Course added to your wishlist!');</script>";
    } else {
        echo "<script>alert('Error adding to wishlist: " . $conn->error . "');</script>";
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['enroll']) && $user_id) {
    $enroll_sql = "INSERT INTO student_courses (student_id, course_id) VALUES ($user_id, $course_id)";
    if ($conn->query($enroll_sql)) {
        $remove_wishlist_sql = "DELETE FROM wishlist WHERE user_id = $user_id AND course_id = $course_id";
        $conn->query($remove_wishlist_sql);
        echo "<script>alert('Enrolled successfully and removed from wishlist!'); window.location.href='my_courses.php';</script>";
    } else {
        echo "Error enrolling in course: " . $conn->error;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_review']) && $user_id) {
    $rating = intval($_POST['rating']);
    $comment = $conn->real_escape_string($_POST['comment']);
    $review_sql = "INSERT INTO course_reviews (course_id, user_id, rating, comment) 
                   VALUES ($course_id, $user_id, $rating, '$comment')";
    if ($conn->query($review_sql)) {
        echo "<script>
            alert('Review submitted successfully!');
            window.location.href = 'course_details.php?course_id=$course_id';
        </script>";
    } else {
        echo "Error submitting review: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo isset($course['title']) ? htmlspecialchars($course['title']) : 'Course Details'; ?> - Details</title>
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
      max-width: 1200px;
      margin: 20px auto;
      padding: 20px;
      background: white;
      border-radius: 10px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .course-header {
      text-align: center;
      margin-bottom: 20px;
    }

    .course-header h1 {
      font-size: 2.5rem;
      color: #0056b3;
    }

    .course-header p {
      font-size: 1.2rem;
      color: #555;
    }

    h2 {
      color: #ffc107;
    }

    .btn, .form-group button {
      display: inline-block;
      margin: 10px auto;
      padding: 10px 20px;
      font-size: 1rem;
      font-weight: bold;
      border-radius: 8px;
      border: none;
      cursor: pointer;
      text-decoration: none;
      transition: background-color 0.3s ease;
    }

    .btn {
      background-color: #0056b3;
      color: white;
    }

    .btn:hover {
      background-color: #003d80;
    }

    .btn.yellow {
      background-color: #ffc107;
      color: #333;
    }

    .btn.yellow:hover {
      background-color: #e0a800;
    }

    .form-group input, .form-group textarea {
      width: 100%;
      padding: 10px;
      margin: 10px 0;
      border: 1px solid #ddd;
      border-radius: 5px;
    }

    .review-card {
      background-color: #f9f9f9;
      padding: 15px;
      margin: 10px 0;
      border-radius: 8px;
      box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .review-card strong {
      color: #0056b3;
    }

    .default-message {
      text-align: center;
      color: #555;
      font-size: 1rem;
      margin: 20px 0;
    }
  </style>
</head>
<body>
  <header>
    <h1>Course Details</h1>
  </header>

  <div class="container">
    <a href="<?php echo isset($_SESSION['user_id']) ? 'courses.php' : 'public_page.php'; ?>" class="btn yellow">Back </a>

    <div class="course-header">
      <?php if ($course) { ?>
        <h1><?php echo htmlspecialchars($course['title']); ?></h1>
        <p><?php echo htmlspecialchars($course['description']); ?></p>
        <p><strong>Duration:</strong> <?php echo htmlspecialchars($course['duration']); ?> hours</p>
      <?php } else { ?>
        <h1>Course Not Found</h1>
        <p class="default-message">We're sorry, but the details for this course are not available at the moment.</p>
      <?php } ?>
    </div>

    <?php if ($course && isset($_SESSION['user_id'])) { ?>
      <form method="POST" action="" style="text-align: center;">
        <button type="submit" name="add_to_wishlist" class="btn yellow">Add to Wishlist</button>
        <button type="submit" name="enroll" class="btn">Enroll Now</button>
      </form>
    <?php } elseif ($course) { ?>
      <p class="default-message">Please log in to enroll or add to the wishlist.</p>
    <?php } ?>

    <h2>Student Reviews</h2>
    <?php if ($reviews_result && $reviews_result->num_rows > 0) { ?>
      <?php while ($review = $reviews_result->fetch_assoc()) { ?>
        <div class="review-card">
          <strong><?php echo htmlspecialchars($review['name']); ?></strong><br>
          Rating: <?php echo htmlspecialchars($review['rating']); ?> ★<br>
          <p><?php echo htmlspecialchars($review['comment']); ?></p>
        </div>
      <?php } ?>
    <?php } else { ?>
      <p class="default-message">No reviews yet. Be the first to leave a review!</p>
    <?php } ?>

    <?php if ($course && isset($_SESSION['user_id'])) { ?>
      <form method="POST" action="" class="form-group">
        <h3>Leave a Review</h3>
        <input type="number" name="rating" min="1" max="5" placeholder="Rating (1-5)" required>
        <textarea name="comment" rows="4" placeholder="Write your review here..." required></textarea>
        <button type="submit" name="submit_review" class="btn yellow">Submit Review</button>
      </form>
    <?php } elseif ($course) { ?>
      <p class="default-message">Please log in to leave a review.</p>
    <?php } ?>
  </div>

  <footer>
    <p>&copy; 2025 Major Quest. All rights reserved.</p>
  </footer>

</body>
</html>
