<?php
include 'db.php';

$id = $_GET['id'];

/* Optional: delete enrollments first (to avoid FK error) */
mysqli_query($conn, "DELETE FROM enrollments WHERE student_id = $id");

/* Delete student */
mysqli_query($conn, "DELETE FROM students WHERE student_id = $id");

header("Location: students.php");
exit;
?>
