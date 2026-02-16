<?php
include "db.php";

$current_time = date("H:i:s");

$query = "
SELECT * FROM timetable 
WHERE lecture_time = ADDTIME('$current_time','00:05:00')
";

$result = mysqli_query($conn,$query);

if(mysqli_num_rows($result) > 0){

    $row = mysqli_fetch_assoc($result);

    $message = "Reminder: Your lecture of ".$row['subject']." will start in 5 minutes.";

    file_get_contents(
        "http://localhost/lecture_system/send_sms.php?mobile="
        .$row['mobile']."&message=".urlencode($message)
    );

    echo "Lecture Found - SMS Sent";

}else{
    echo "No Lecture";
}
?>

