<?php
include 'db.php';

if(isset($_GET['id'])) {
    $id = intval($_GET['id']);
    mysqli_query($conn, "DELETE FROM enrollments WHERE enrollment_id='$id'");
}

header("Location: view_enrollments.php");
exit;
?>