<?php
include 'db.php';

if (isset($_POST['submit'])) {
    $teacher_id = intval($_POST['teacher_id']);
    $course_id = intval($_POST['course_id']);

    // Validation
    if ($teacher_id == '' || $course_id == '') {
        $error = "Please select both teacher and course.";
    } else {
        // Prevent duplicate assignment
        $check = mysqli_query($conn, "
            SELECT * FROM assignments 
            WHERE teacher_id='$teacher_id' AND course_id='$course_id'
        ");
        if (mysqli_num_rows($check) > 0) {
            $error = "This teacher is already assigned to this course.";
        } else {
            mysqli_query($conn, "
                INSERT INTO assignments (teacher_id, course_id, assign_date)
                VALUES ('$teacher_id', '$course_id', CURDATE())
            ");
            $success = "Teacher assigned successfully!";
        }
    }
}

// Fetch teachers and courses
$teachers = mysqli_query($conn, "SELECT * FROM teachers ORDER BY first_name");
$courses = mysqli_query($conn, "SELECT * FROM courses ORDER BY course_name");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Assign Teacher</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h3>Assign Teacher</h3>
    <a href="view_assignments.php" class="btn btn-secondary mb-3">Back to Assignments</a>

    <?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
    <?php if(isset($success)) echo "<div class='alert alert-success'>$success</div>"; ?>

    <form method="post">
        <div class="mb-3">
            <label class="form-label">Select Teacher</label>
            <select class="form-control" name="teacher_id" required>
                <option value="">-- Choose Teacher --</option>
                <?php while($t = mysqli_fetch_assoc($teachers)) {
                    echo "<option value='{$t['teacher_id']}'>{$t['first_name']} {$t['last_name']}</option>";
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

        <button class="btn btn-success" name="submit">Assign Teacher</button>
    </form>
</div>
</body>
</html>
