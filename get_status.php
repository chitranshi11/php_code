<?php
include "db.php";
$query = "SELECT * FROM teacher_status ORDER BY updated_at DESC LIMIT 1"; $result = mysqli_query($conn,$query);
$row = mysqli_fetch_assoc($result);
echo json_encode($row);
?>