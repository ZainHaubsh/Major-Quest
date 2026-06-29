<?php
// Backend PHP Code
require_once 'db.php';
session_start();

$action = $_GET['action'] ?? '';

if (!isset($_SESSION['user_id'])) {
    die(json_encode(["error" => "Please log in."]));
}

$user_id = $_SESSION['user_id'];

if ($action === 'view') {
    // Fetch wishlist items
    $query = "
        SELECT courses.id, courses.name, courses.description 
        FROM wishlist 
        INNER JOIN courses ON wishlist.course_id = courses.id 
        WHERE wishlist.user_id = ?
    ";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    $wishlist_items = [];
    while ($row = $result->fetch_assoc()) {
        $wishlist_items[] = $row;
    }

    header('Content-Type: application/json');
    echo json_encode($wishlist_items);
    exit();
}

if ($action === 'remove') {
    // Remove course from wishlist
    $data = json_decode(file_get_contents('php://input'), true);
    $course_id = $data['course_id'] ?? 0;

    $query = "DELETE FROM wishlist WHERE user_id = ? AND course_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ii", $user_id, $course_id);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        echo json_encode(["message" => "Item removed from wishlist."]);
    } else {
        echo json_encode(["error" => "Item not found."]);
    }
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Wishlist</title>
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

    .container {
      max-width: 600px;
      margin: 20px auto;
      padding: 20px;
      background: white;
      border-radius: 10px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .wishlist-section {
      margin: 20px 0;
    }

    .wishlist-section h2 {
      background-color: #0056b3;
      color: white;
      padding: 10px;
      border-radius: 5px;
      font-size: 1.5rem;
    }

    .wishlist-section p {
      padding: 10px;
      background-color: #f4f6f9;
      border-radius: 5px;
      margin: 10px 0;
      font-size: 1rem;
    }

    .btn-container {
      text-align: center;
      margin: 20px 0;
    }

    .btn {
      display: inline-block;
      background-color: #ffc107;
      color: #333;
      padding: 10px 20px;
      border-radius: 5px;
      text-decoration: none;
      font-size: 1rem;
      margin: 5px;
      transition: background 0.3s ease, color 0.3s ease;
    }

    .btn:hover {
      background-color: #e0a800;
      color: white;
    }

    footer {
      text-align: center;
      padding: 10px;
      background-color: #00274d;
      color: white;
      position: fixed;
      width: 100%;
      bottom: 0;
    }
  </style>
</head>
<body>
  <header>
    <h1>My Wishlist</h1>
  </header>
  <nav>
    <a href="student_dashboard.php">Home</a>
    <a href="wishlist.php?action=view">View Wishlist</a>
    <a href="courses.php">Courses</a>
    <a href="my_courses.php">My Courses</a>
    <a href="logout.php">Log Out</a>
  </nav>

  <div class="container">
    <div class="wishlist-section">
      <h2>Your Wishlist</h2>
      <div id="wishlist-container">
        <p>No courses in your wishlist.</p>
      </div>
    </div>

    <!-- Button to Go Back -->
    <div class="btn-container">
      <a href="profile.php" class="btn">Back</a>
    </div>
  </div>

  <footer>
    <p>&copy; 2025 Major Quest. All rights reserved.</p>
  </footer>

  <script>
    const container = document.getElementById('wishlist-container');
    fetch('wishlist.php?action=view')
      .then(response => response.json())
      .then(data => {
        if (data.length === 0) {
          container.innerHTML = '<p>No courses in your wishlist.</p>';
        } else {
          container.innerHTML = '';
          data.forEach(item => {
            const div = document.createElement('div');
            div.className = 'wishlist-item';
            div.innerHTML = `
              <p><strong>${item.name}</strong></p>
              <p>${item.description}</p>
              <button class="btn" onclick="removeFromWishlist(${item.id})">Remove</button>
            `;
            container.appendChild(div);
          });
        }
      })
      .catch(() => {
        container.innerHTML = '<p>No items in wishlist.</p>';
      });

    function removeFromWishlist(courseId) {
      fetch('wishlist.php?action=remove', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ course_id: courseId })
      }).then(() => location.reload());
    }
  </script>
</body>
</html>
