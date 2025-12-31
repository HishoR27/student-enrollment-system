<?php
include 'db.php';

$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM students WHERE student_id = $id");
$student = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-warning d-flex justify-content-between">
            <span>Edit Student</span>
            <a href="students.php" class="btn btn-light btn-sm">← Back</a>
        </div>
        <div class="card-body">
            <form method="post">
                <input class="form-control mb-2" name="first_name" value="<?= $student['first_name'] ?>" required>
                <input class="form-control mb-2" name="last_name" value="<?= $student['last_name'] ?>" required>
                <input class="form-control mb-2" name="email" value="<?= $student['email'] ?>">
                <input class="form-control mb-2" name="phone" value="<?= $student['phone'] ?>">

                <button class="btn btn-success" name="update">Update Student</button>
            </form>
        </div>
    </div>
</div>

<?php
if (isset($_POST['update'])) {
    mysqli_query($conn, "
        UPDATE students SET
            first_name='$_POST[first_name]',
            last_name='$_POST[last_name]',
            email='$_POST[email]',
            phone='$_POST[phone]'
        WHERE student_id=$id
    ");

    echo "<script>
            alert('Student Updated Successfully');
            window.location.href='students.php';
          </script>";
}
?>

</body>
</html>
