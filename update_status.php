<?php
include "db.php";
$teacher = $_POST['teacher'];
$status = $_POST['status'];
$assignment = $_POST['assignment'];
$query = " INSERT INTO teacher_status (teacher_name,status,assignment) VALUES ('$teacher','$status','$assignment') ";
mysqli_query($conn,$query);
echo "Status Updated";
?>