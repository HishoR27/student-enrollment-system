<?php include 'db.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Teacher</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
<div class="card shadow">
<div class="card-header bg-primary text-white d-flex justify-content-between">
    <span>Add Teacher</span>
    <a href="teachers.php" class="btn btn-light btn-sm">← Back</a>
</div>

<div class="card-body">
<form method="post">
    <input class="form-control mb-2" name="first_name" placeholder="First Name" required>
    <input class="form-control mb-2" name="last_name" placeholder="Last Name" required>
    <input class="form-control mb-2" name="email" placeholder="Email">
    <input class="form-control mb-2" name="department" placeholder="Department">

    <button class="btn btn-success" name="save">Save Teacher</button>
</form>
</div>
</div>
</div>

<?php
if (isset($_POST['save'])) {

    $email = $_POST['email'];

    // Check duplicate teacher email
    $check = mysqli_query($conn, "
        SELECT * FROM teachers 
        WHERE email='$email'
    ");

    if (mysqli_num_rows($check) > 0) {
        echo "<script>
                alert('Teacher with same Email already exists!');
              </script>";
    } else {
        mysqli_query($conn, "
            INSERT INTO teachers (first_name, last_name, email, department)
            VALUES ('$_POST[first_name]', '$_POST[last_name]', '$email', '$_POST[department]')
        ");

        echo "<script>
                alert('Teacher Added Successfully');
                window.location.href='teachers.php';
              </script>";
    }
}
?>


</body>
</html>
