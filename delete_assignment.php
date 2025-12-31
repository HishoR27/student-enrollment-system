<?php
include 'db.php';

if(isset($_GET['id'])) {
    $id = intval($_GET['id']);
    mysqli_query($conn, "DELETE FROM assignments WHERE assignment_id='$id'");
}

header("Location: view_assignments.php");
exit;
