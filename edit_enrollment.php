<?php
include 'db.php';

$id = intval($_GET['id']);
$result = mysqli_query($conn, "SELECT * FROM enrollments WHERE enrollment_id='$id'");
$row = mysqli_fetch_assoc($result);

if (!$row) {
    die("Enrollment not found.");
}

$student_id = $row['student_id'];
$course_id = $row['course_id'];

if (isset($_POST['submit'])) {
    $student_id = intval($_POST['student_id']);
    $course_id = intval($_POST['course_id']);

    if ($student_id == '' || $course_id == '') {
        $error = "Please select both student and course.";
    } else {
        // Check for duplicate enrollment (exclude current record)
        $check = mysqli_query($conn, "
            SELECT * FROM enrollments 
            WHERE student_id='$student_id' AND course_id='$course_id' AND enrollment_id != '$id'
        ");
        if (mysqli_num_rows($check) > 0) {
            $error = "This student is already enrolled in the selected course.";
        } else {
            mysqli_query($conn, "
                UPDATE enrollments 
                SET student_id='$student_id', course_id='$course_id'
                WHERE enrollment_id='$id'
            ");
            $success = "Enrollment updated successfully!";
        }
    }
}

// Fetch students and courses
$students = mysqli_query($conn, "SELECT * FROM students ORDER BY first_name");
$courses = mysqli_query($conn, "SELECT * FROM courses ORDER BY course_name");
?>


<!DOCTYPE html>
<html>
<head>
    <title>Edit Enrollment</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h3>Edit Enrollment</h3>
    <a href="view_enrollments.php" class="btn btn-secondary mb-3">Back to Enrollments</a>

    <?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
    <?php if(isset($success)) echo "<div class='alert alert-success'>$success</div>"; ?>

    <form method="post">
        <div class="mb-3">
            <label class="form-label">Select Student</label>
            <select class="form-control" name="student_id" required>
                <option value="">-- Choose Student --</option>
                <?php while($s = mysqli_fetch_assoc($students)) {
                    $selected = ($s['student_id'] == $student_id) ? 'selected' : '';
                    echo "<option value='{$s['student_id']}' $selected>{$s['first_name']} {$s['last_name']}</option>";
                } ?>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Select Course</label>
            <select class="form-control" name="course_id" required>
                <option value="">-- Choose Course --</option>
                <?php while($c = mysqli_fetch_assoc($courses)) {
                    $selected = ($c['course_id'] == $course_id) ? 'selected' : '';
                    echo "<option value='{$c['course_id']}' $selected>{$c['course_name']}</option>";
                } ?>
            </select>
        </div>
        <button class="btn btn-success" name="submit">Update Enrollment</button>
    </form>
</div>
</body>
</html>
