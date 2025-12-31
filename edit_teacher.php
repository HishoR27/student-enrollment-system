<?php
include 'db.php';
$id = $_GET['id'];

$result = mysqli_query($conn, "SELECT * FROM teachers WHERE teacher_id=$id");
$teacher = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Teacher</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
<div class="card shadow">
<div class="card-header bg-warning d-flex justify-content-between">
    <span>Edit Teacher</span>
    <a href="teachers.php" class="btn btn-light btn-sm">← Back</a>
</div>

<div class="card-body">
<form method="post">
    <input class="form-control mb-2" name="first_name" value="<?= $teacher['first_name'] ?>" required>
    <input class="form-control mb-2" name="last_name" value="<?= $teacher['last_name'] ?>" required>
    <input class="form-control mb-2" name="email" value="<?= $teacher['email'] ?>">
    <input class="form-control mb-2" name="department" value="<?= $teacher['department'] ?>">

    <button class="btn btn-success" name="update">Update Teacher</button>
</form>
</div>
</div>
</div>

<?php
if (isset($_POST['update'])) {
    mysqli_query($conn, "
        UPDATE teachers SET
            first_name='$_POST[first_name]',
            last_name='$_POST[last_name]',
            email='$_POST[email]',
            department='$_POST[department]'
        WHERE teacher_id=$id
    ");

    echo "<script>
            alert('Teacher Updated Successfully');
            window.location.href='teachers.php';
          </script>";
}
?>

</body>
</html>
