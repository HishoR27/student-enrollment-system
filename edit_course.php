<?php
include 'db.php';
$id = $_GET['id'];

$result = mysqli_query($conn, "SELECT * FROM courses WHERE course_id=$id");
$course = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Course</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
<div class="card shadow">
<div class="card-header bg-warning d-flex justify-content-between">
    <span>Edit Course</span>
    <a href="courses.php" class="btn btn-light btn-sm">← Back</a>
</div>

<div class="card-body">
<form method="post">
    <input class="form-control mb-2" name="course_name" value="<?= $course['course_name'] ?>" required>
    <input class="form-control mb-2" name="course_code" value="<?= $course['course_code'] ?>">
    <input class="form-control mb-2" name="credits" value="<?= $course['credits'] ?>">

    <button class="btn btn-success" name="update">Update Course</button>
</form>
</div>
</div>
</div>

<?php
if (isset($_POST['update'])) {
    mysqli_query($conn, "
        UPDATE courses SET
            course_name='$_POST[course_name]',
            course_code='$_POST[course_code]',
            credits='$_POST[credits]'
        WHERE course_id=$id
    ");

    echo "<script>
            alert('Course Updated Successfully');
            window.location.href='courses.php';
          </script>";
}
?>

</body>
</html>
