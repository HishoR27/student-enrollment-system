<?php
include 'db.php';

if (isset($_POST['submit'])) {
    $student_id = intval($_POST['student_id']);
    $course_id = intval($_POST['course_id']);

    // Validation
    if ($student_id == '' || $course_id == '') {
        $error = "Please select both student and course.";
    } else {
        // Check for duplicate enrollment
        $check = mysqli_query($conn, "
            SELECT * FROM enrollments 
            WHERE student_id='$student_id' AND course_id='$course_id'
        ");
        if (mysqli_num_rows($check) > 0) {
            $error = "This student is already enrolled in the selected course.";
        } else {
            mysqli_query($conn, "
                INSERT INTO enrollments (student_id, course_id, enroll_date)
                VALUES ('$student_id', '$course_id', CURDATE())
            ");
            $success = "Enrollment added successfully!";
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
    <title>Add Enrollment</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h3>Add Enrollment</h3>
    <a href="view_enrollments.php" class="btn btn-secondary mb-3">Back to Enrollments</a>

    <?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
    <?php if(isset($success)) echo "<div class='alert alert-success'>$success</div>"; ?>

    <form method="post">
        <div class="mb-3">
            <label class="form-label">Select Student</label>
            <select class="form-control" name="student_id" required>
                <option value="">-- Choose Student --</option>
                <?php while($s = mysqli_fetch_assoc($students)) {
                    echo "<option value='{$s['student_id']}'>{$s['first_name']} {$s['last_name']}</option>";
                } ?>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Select Course</label>
            <select class="form-control" name="course_id" required>
                <option value="">-- Choose Course --</option>
                <?php while($c = mysqli_fetch_assoc($courses)) {
                    echo "<option value='{$c['course_id']}'>{$c['course_name']}</option>";
                } ?>
            </select>
        </div>
        <button class="btn btn-success" name="submit">Add Enrollment</button>
    </form>
</div>
</body>
</html>
