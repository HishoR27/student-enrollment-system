<?php
include 'db.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Teacher Assignments</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <a href="admin_dashboard.php" class="btn btn-primary btn-sm m-2">← Home</a>
<div class="container mt-5">
    <h3>Teacher Assignments</h3>
    <a href="add_assignment.php" class="btn btn-success mb-3">Assign Teacher</a>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>Teacher</th>
                <th>Course</th>
                <th>Assign Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $result = mysqli_query($conn, "
            SELECT a.assignment_id, t.first_name, t.last_name, c.course_name, a.assign_date
            FROM assignments a
            JOIN teachers t ON a.teacher_id = t.teacher_id
            JOIN courses c ON a.course_id = c.course_id
            ORDER BY a.assign_date DESC
        ");

        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>
                    <td>{$row['first_name']} {$row['last_name']}</td>
                    <td>{$row['course_name']}</td>
                    <td>{$row['assign_date']}</td>
                    <td>
                        <a href='edit_assignment.php?id={$row['assignment_id']}' class='btn btn-warning btn-sm'>Edit</a>
                        <a href='delete_assignment.php?id={$row['assignment_id']}' class='btn btn-danger btn-sm' onclick='return confirm(\"Are you sure?\")'>Delete</a>
                    </td>
                  </tr>";
        }
        ?>
        </tbody>
    </table>
</div>
</body>
</html>
