<?php
include 'db.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Enrollments</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <a href="admin_dashboard.php" class="btn btn-primary btn-sm m-2">← Home</a>
<div class="container mt-5">
    <h3>Student Enrollments</h3>
    <a href="add_enrollment.php" class="btn btn-success mb-3">Add Enrollment</a>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>Student Name</th>
                <th>Course Name</th>
                <th>Enroll Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $result = mysqli_query($conn, "
            SELECT e.enrollment_id, s.first_name, s.last_name, c.course_name, e.enroll_date
            FROM enrollments e
            JOIN students s ON e.student_id = s.student_id
            JOIN courses c ON e.course_id = c.course_id
            ORDER BY e.enroll_date DESC
        ");

        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>
                    <td>{$row['first_name']} {$row['last_name']}</td>
                    <td>{$row['course_name']}</td>
                    <td>{$row['enroll_date']}</td>
                    <td>
                        <a href='edit_enrollment.php?id={$row['enrollment_id']}' class='btn btn-warning btn-sm'>Edit</a>
                        <a href='delete_enrollment.php?id={$row['enrollment_id']}' class='btn btn-danger btn-sm' onclick='return confirm(\"Are you sure?\")'>Delete</a>
                    </td>
                  </tr>";
        }
        ?>
        </tbody>
    </table>
</div>
</body>
</html>
