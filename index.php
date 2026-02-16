<?php
include "db.php"; $result = mysqli_query($conn,"SELECT * FROM teacher_status ORDER BY updated_at DESC"); ?>
<h2>Teacher Availability & Assignment</h2>
<table border="1">
    <tr>
        <th>Teacher</th>
        <th>Status</th>
        <th>Assignment</th>
    </tr>
    <?php while($row=mysqli_fetch_assoc($result)){ ?>
        <tr>
            <td><?php echo $row['teacher_name']; ?></td>
            <td><?php echo $row['status']; ?></td>
            <td><?php echo $row['assignment']; ?></td>
        </tr>
    <?php } ?>
</table>