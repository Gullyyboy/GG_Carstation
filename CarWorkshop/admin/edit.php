<?php

include '../includes/db.php';


$id=$_GET['id'];



$sql="
SELECT *

FROM appointments

WHERE id=$id
";


$result=mysqli_query($conn,$sql);


$data=mysqli_fetch_assoc($result);



?>


<!DOCTYPE html>

<html>

<head>

<title>Edit Appointment</title>


<style>

body{

font-family:Arial;

background:#f5f7fb;

}


.container{

width:500px;

background:white;

margin:50px auto;

padding:30px;

border-radius:15px;

}


input,select{

width:100%;

padding:12px;

margin:10px 0;

}


button{

width:100%;

padding:12px;

background:#2563eb;

color:white;

border:none;

}


</style>


</head>


<body>


<div class="container">


<h2>Edit Appointment</h2>



<form action="update.php" method="POST">


<input 
type="hidden"
name="id"
value="<?php echo $data['id']; ?>"
>


<label>Date</label>


<input

type="date"

name="appointment_date"

value="<?php echo $data['appointment_date']; ?>"

>



<label>Mechanic</label>


<select name="mechanic_id">



<?php


$sql="
SELECT * FROM mechanics
";


$result=mysqli_query($conn,$sql);



while($row=mysqli_fetch_assoc($result))

{


$selected="";


if($row['id']==$data['mechanic_id'])
{

$selected="selected";

}


?>


<option 

value="<?php echo $row['id']; ?>"

<?php echo $selected; ?>

>


<?php echo $row['mechanic_name']; ?>


</option>



<?php

}

?>



</select>



<button>

Update Appointment

</button>


</form>


</div>


</body>

</html>