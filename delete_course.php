<?php
include 'db.php';
$id = $_GET['id'];

/* Remove relations first */
mysqli_query($conn, "DELETE FROM enrollments WHERE course_id=$id");
mysqli_query($conn, "DELETE FROM course_teachers WHERE course_id=$id");

/* Delete course */
mysqli_query($conn, "DELETE FROM courses WHERE course_id=$id");

header("Location: courses.php");
exit;
?>
