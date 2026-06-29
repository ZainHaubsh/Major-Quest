<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit();
}

$sql_reviews = "
    SELECT 
        course_reviews.id, 
        course_reviews.comment, 
        course_reviews.rating, 
        users.name AS reviewer_name, 
        courses.title AS course_title 
    FROM course_reviews
    JOIN users ON course_reviews.user_id = users.id
    JOIN courses ON course_reviews.course_id = courses.id";
$result_reviews = $conn->query($sql_reviews);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_review'])) {
    $review_id = $_POST['review_id'];
    $delete_sql = "DELETE FROM course_reviews WHERE id = $review_id";
    if ($conn->query($delete_sql)) {
        echo "<script>alert('Review deleted successfully!'); window.location.href = 'manage_reviews.php';</script>";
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
  <title>Manage Reviews</title>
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
    <h1>Manage Reviews</h1>
  </header>
  <div class="container">
    <h2>Review List</h2>
    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Course Title</th>
          <th>Reviewer</th>
          <th>Rating</th>
          <th>Review</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($result_reviews->num_rows > 0) { ?>
          <?php while ($review = $result_reviews->fetch_assoc()) { ?>
            <tr>
              <td><?php echo htmlspecialchars($review['id']); ?></td>
              <td><?php echo htmlspecialchars($review['course_title']); ?></td>
              <td><?php echo htmlspecialchars($review['reviewer_name']); ?></td>
              <td><?php echo htmlspecialchars($review['rating']); ?> ★</td>
              <td><?php echo htmlspecialchars($review['comment']); ?></td>
              <td>
                <form method="POST" style="display: inline;">
                  <input type="hidden" name="review_id" value="<?php echo $review['id']; ?>">
                  <button type="submit" name="delete_review" class="btn">Delete</button>
                </form>
              </td>
            </tr>
          <?php } ?>
        <?php } else { ?>
          <tr>
            <td colspan="6" style="text-align: center;">No reviews available.</td>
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
