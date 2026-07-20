<?php

session_start();


// Default admin account

$admin_username="admin";

$admin_password="12345";



$username=$_POST['username'];

$password=$_POST['password'];



if(

$username==$admin_username &&

$password==$admin_password

)

{


$_SESSION['admin']=$username;


header("Location: dashboard.php");


exit();


}

else{


header("Location: login.php?error=1");


exit();


}


?>