<?php
include 'db.php';
$id = $_GET['id'];

/* Remove relations first */
mysqli_query($conn, "DELETE FROM course_teachers WHERE teacher_id=$id");

/* Delete teacher */
mysqli_query($conn, "DELETE FROM teachers WHERE teacher_id=$id");

header("Location: teachers.php");
exit;
?>
