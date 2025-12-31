<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Courses</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<a href="admin_dashboard.php" class="btn btn-primary btn-sm m-2">← Home</a>
<div class="container mt-5">
<div class="card shadow">
<div class="card-header bg-dark text-white d-flex justify-content-between">
    <h4 class="mb-0">Course List</h4>
    <a href="add_course.php" class="btn btn-success btn-sm">+ Add Course</a>
</div>

<div class="card-body">
<table class="table table-bordered table-hover">
<thead class="table-success">
<tr>
    <th>ID</th>
    <th>Course Name</th>
    <th>Course Code</th>
    <th>Credits</th>
    <th width="180">Actions</th>
</tr>
</thead>
<tbody>

<?php
$result = mysqli_query($conn, "SELECT * FROM courses ORDER BY course_id DESC");

if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>
                <td>{$row['course_id']}</td>
                <td>{$row['course_name']}</td>
                <td>{$row['course_code']}</td>
                <td>{$row['credits']}</td>
                <td>
                    <a href='edit_course.php?id={$row['course_id']}' class='btn btn-warning btn-sm'>Edit</a>
                    <a href='delete_course.php?id={$row['course_id']}'
                       class='btn btn-danger btn-sm'
                       onclick=\"return confirm('Delete this course?');\">
                       Delete
                    </a>
                </td>
              </tr>";
    }
} else {
    echo "<tr><td colspan='5' class='text-center'>No courses found</td></tr>";
}
?>

</tbody>
</table>
</div>
</div>
</div>

</body>
</html>
