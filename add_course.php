<?php include 'db.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Course</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
<div class="card shadow">
<div class="card-header bg-primary text-white d-flex justify-content-between">
    <span>Add Course</span>
    <a href="courses.php" class="btn btn-light btn-sm">← Back</a>
</div>


<div class="card-body">
<form method="post">
    <input class="form-control mb-2" name="course_name" placeholder="Course Name" required>
    <input class="form-control mb-2" name="course_code" placeholder="Course Code">
    <input class="form-control mb-2" name="credits" placeholder="Credits">

    <button class="btn btn-success" name="save">Save Course</button>
</form>
</div>
</div>
</div>

<?php
if (isset($_POST['save'])) {

    $course_code = $_POST['course_code'];

    // Check duplicate course code
    $check = mysqli_query($conn, "
        SELECT * FROM courses 
        WHERE course_code='$course_code'
    ");

    if (mysqli_num_rows($check) > 0) {
        echo "<script>
                alert('Course with same Course Code already exists!');
              </script>";
    } else {
        mysqli_query($conn, "
            INSERT INTO courses (course_name, course_code, credits)
            VALUES ('$_POST[course_name]', '$course_code', '$_POST[credits]')
        ");

        echo "<script>
                alert('Course Added Successfully');
                window.location.href='courses.php';
              </script>";
    }
}
?>

?>
</body>
</html>
