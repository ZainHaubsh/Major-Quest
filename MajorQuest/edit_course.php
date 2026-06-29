<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'instructor') {
    header('Location: login.php');
    exit();
}

$course_id = isset($_GET['course_id']) ? intval($_GET['course_id']) : 0;

$course_sql = "SELECT * FROM courses WHERE id = $course_id";
$course_result = $conn->query($course_sql);
$course = $course_result->fetch_assoc();

if (!$course) {
    die("Course not found.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $syllabus = $_POST['syllabus'];
    
    if (isset($_FILES['syllabus_file']) && $_FILES['syllabus_file']['error'] == 0) {
        $file_name = $_FILES['syllabus_file']['name'];
        $file_tmp_name = $_FILES['syllabus_file']['tmp_name'];
        $file_ext = pathinfo($file_name, PATHINFO_EXTENSION);
        $new_file_name = 'syllabus_' . $course_id . '.' . $file_ext;

        $upload_dir = 'uploads/syllabi/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        $file_path = $upload_dir . $new_file_name;
        move_uploaded_file($file_tmp_name, $file_path);

        $update_sql = "UPDATE courses SET title = '$title', description = '$description', syllabus = '$syllabus', syllabus_file = '$new_file_name' WHERE id = $course_id";
    } else {
        $update_sql = "UPDATE courses SET title = '$title', description = '$description', syllabus = '$syllabus' WHERE id = $course_id";
    }

    if ($conn->query($update_sql) === TRUE) {
        echo "<script>alert('Course updated successfully!'); window.location.href = 'course_details_instructor.php?course_id=$course_id';</script>";
    } else {
        echo "Error updating course: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Course - Major Quest</title>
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

    h1 {
      text-align: center;
      margin-bottom: 20px;
    }

    label {
      font-weight: bold;
      display: block;
      margin-top: 10px;
    }

    input, textarea {
      width: 100%;
      padding: 10px;
      margin-top: 5px;
      margin-bottom: 15px;
      border-radius: 5px;
      border: 1px solid #ddd;
    }

    textarea {
      resize: none; 
      height: 150px; 
    }
    .btn, .back-btn {
      width: auto;
      padding: 10px 20px; 
      font-size: 1rem; 
      border-radius: 5px;
      font-weight: bold;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }

    .back-btn {
      text-align: center;
      text-decoration: none;
      background-color: #0056b3;
      color: white;
    }

    .back-btn:hover {
      background-color: #003d80;
    }

    .btn {
      background-color: #ffc107;
      color: #333;
    }

    .btn:hover {
      background-color: #e0a800;
      color: white;
    }
    .container {
      max-width: 1200px;
      margin: 20px auto;
      padding: 20px;
      background: white;
      border-radius: 10px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
      margin-bottom: 80px; 
    }

    footer {
      text-align: center;
      padding: 10px;
      background-color: #00274d;
      color: white;
      position: fixed;
      width: 100%;
      bottom: 0;
      left: 0;
    }

    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f4f6f9;
      color: #333;
      margin: 0;
      padding: 0;
      padding-bottom: 80px; 
    }
  </style>
</head>
<body>
  <div class="container">
    <h1>Edit Course Details</h1>
    <form method="POST" enctype="multipart/form-data" action="edit_course.php?course_id=<?php echo $course_id; ?>">
      <label for="title">Course Title</label>
      <input type="text" name="title" id="title" value="<?php echo htmlspecialchars($course['title']); ?>" required>

      <label for="description">Course Description</label>
      <textarea name="description" id="description" rows="4" required><?php echo htmlspecialchars($course['description']); ?></textarea>

      <label for="syllabus">Course Syllabus</label>
      <textarea name="syllabus" id="syllabus" rows="6" required><?php echo htmlspecialchars($course['syllabus']); ?></textarea>

      <label for="syllabus_file">Upload New Syllabus</label>
      <input type="file" name="syllabus_file" id="syllabus_file" accept=".pdf,.docx,.txt">

      <button type="submit" class="btn">Save Changes</button>
    </form>

    <a href="course_details_instructor.php?course_id=<?php echo $course_id; ?>" class="back-btn">Back to Course Details</a>
  </div>
  
  <footer>
    <p>&copy; 2025 Major Quest. All rights reserved.</p>
  </footer>
</body>
</html>
