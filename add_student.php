<?php include 'db.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-primary text-white d-flex justify-content-between">
            <span>Add Student</span>
            <a href="students.php" class="btn btn-light btn-sm">← Back</a>
        </div>

        <div class="card-body">
            <form method="post">
                <input class="form-control mb-2" name="first_name" placeholder="First Name" required>
                <input class="form-control mb-2" name="last_name" placeholder="Last Name" required>
                <input class="form-control mb-2" name="email" placeholder="Email">
                <input class="form-control mb-2" name="phone" placeholder="Phone">

                <button class="btn btn-success" name="save">Save Student</button>
            </form>
        </div>
    </div>  
</div>

<?php
if (isset($_POST['save'])) {

    $email = $_POST['email'];
    $phone = $_POST['phone'];

    // Check duplicate (email or phone)
    $check = mysqli_query($conn, "
        SELECT * FROM students 
        WHERE email='$email' OR phone='$phone'
    ");

    if (mysqli_num_rows($check) > 0) {
        echo "<script>
                alert('Student with same Email or Phone already exists!');
              </script>";
    } else {
        mysqli_query($conn, "
            INSERT INTO students (first_name, last_name, email, phone)
            VALUES ('$_POST[first_name]', '$_POST[last_name]', '$email', '$phone')
        ");

        echo "<script>
                alert('Student Added Successfully');
                window.location.href='students.php';
              </script>";
    }
}
?>

</body>
</html>
