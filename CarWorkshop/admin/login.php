<?php

session_start();

if(isset($_SESSION['admin'])){

    header("Location: dashboard.php");

    exit();

}

?>


<!DOCTYPE html>

<html>

<head>

<title>Admin Login</title>


<style>

body{

font-family:Poppins,Arial;

background:#f5f7fb;

height:100vh;

display:flex;

justify-content:center;

align-items:center;

}


.login-box{

background:white;

width:400px;

padding:40px;

border-radius:15px;

box-shadow:0 10px 30px rgba(0,0,0,.15);

}


h2{

text-align:center;

margin-bottom:25px;

}


input{

width:100%;

padding:12px;

margin-bottom:15px;

border:1px solid #ddd;

border-radius:8px;

}


button{

width:100%;

padding:12px;

background:#2563eb;

color:white;

border:none;

border-radius:8px;

font-size:16px;

cursor:pointer;

}


button:hover{

background:#1d4ed8;

}

.home-button{
    display:block;
    margin-top:18px;
    text-align:center;
    color:#2563eb;
    text-decoration:none;
    font-weight:600;
}

.home-button:hover{
    color:#1d4ed8;
}

.error{

color:red;

text-align:center;

margin-bottom:15px;

}


</style>


</head>


<body>


<div class="login-box">


<h2>

Admin Login

</h2>


<?php


if(isset($_GET['error']))

{

echo "<p class='error'>Invalid Username or Password</p>";

}


?>


<form action="check_login.php" method="POST">


<input 

type="text"

name="username"

placeholder="Username"

required>



<input

type="password"

name="password"

placeholder="Password"

required>



<button>

Login

</button>

</form>

<a href="../index.php" class="home-button">Return to Homepage</a>

</div>


</body>


</html>
