<?php

include 'includes/db.php';

$sql = "INSERT INTO appointments
(client_name,address,phone,license_no,engine_no,appointment_date,mechanic_id)

VALUES

('Galib',
'Dhaka',
'01712345678',
'DHA-12345',
'987654321',
'2026-07-20',
1)";

if(mysqli_query($conn,$sql)){
    echo "Appointment Added Successfully";
}
else{
    echo "Error";
}

?>