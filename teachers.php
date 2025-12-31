<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Teachers</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<a href="admin_dashboard.php" class="btn btn-primary btn-sm m-2">← Home</a>
<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-dark text-white d-flex justify-content-between">
            <h4 class="mb-0">Teacher List</h4>
            <a href="add_teacher.php" class="btn btn-success btn-sm">+ Add Teacher</a>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-hover">
                <thead class="table-info">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Department</th>
                    <th width="180">Actions</th>
                </tr>
                </thead>
                <tbody>

                <?php
                $result = mysqli_query($conn, "SELECT * FROM teachers ORDER BY teacher_id DESC");

                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<tr>
                                <td>{$row['teacher_id']}</td>
                                <td>{$row['first_name']} {$row['last_name']}</td>
                                <td>{$row['email']}</td>
                                <td>{$row['department']}</td>
                                <td>
                                    <a href='edit_teacher.php?id={$row['teacher_id']}' class='btn btn-warning btn-sm'>Edit</a>
                                    <a href='delete_teacher.php?id={$row['teacher_id']}'
                                    class='btn btn-danger btn-sm'
                                    onclick=\"return confirm('Delete this teacher?');\">
                                    Delete
                                    </a>
                                </td>
                            </tr>";
                    }
                } else {
                    echo "<tr><td colspan='5' class='text-center'>No teachers found</td></tr>";
                }
                ?>

                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>
