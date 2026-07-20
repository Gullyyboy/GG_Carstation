<?php

include '../includes/db.php';



$id=$_POST['id'];

$date=$_POST['appointment_date'];

$mechanic=$_POST['mechanic_id'];



// Check mechanic capacity


$sql="
SELECT COUNT(*) AS total

FROM appointments

WHERE mechanic_id=?

AND appointment_date=?

AND id!=?

";


$stmt=mysqli_prepare($conn,$sql);



mysqli_stmt_bind_param(

$stmt,

"isi",

$mechanic,

$date,

$id

);



mysqli_stmt_execute($stmt);



$result=mysqli_stmt_get_result($stmt);



$row=mysqli_fetch_assoc($result);



if($row['total']>=4)

{

echo "

<h2>

Mechanic already has 4 appointments on this date.

</h2>

<a href='dashboard.php'>

Back

</a>

";


exit();

}





// Update


$sql="

UPDATE appointments

SET

appointment_date=?,

mechanic_id=?

WHERE id=?

";



$stmt=mysqli_prepare($conn,$sql);



mysqli_stmt_bind_param(

$stmt,

"sii",

$date,

$mechanic,

$id

);



if(mysqli_stmt_execute($stmt))

{


header("Location: dashboard.php");


}

else{


echo "Update Failed";


}


?>