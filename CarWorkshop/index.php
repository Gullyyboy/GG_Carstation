<?php
include 'includes/db.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Car Workshop Appointment</title>

<link rel="stylesheet" href="css/style.css?v=2">

<link rel="preconnect" href="https://fonts.googleapis.com">

<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

</head>

<body>

<!-- ================= NAVBAR ================= -->

<nav>

    <div class="logo">

        <i class="fa-solid fa-screwdriver-wrench"></i>

        GG_CarStation

    </div>

    <!-- <ul>

        <li><a href="#">Home</a></li>

        <li><a href="#">Appointment</a></li>

        <li><a href="#">Mechanics</a></li>

        <li><a href="#">Contact</a></li>

    </ul> -->
    <a class="admin-btn" href="admin/login.php">

    <i class="fa-solid fa-user-shield"></i>

    Admin

    </a>
</nav>

<!-- ================= HERO ================= -->

<section class="hero">

<div class="hero-left">

<h1>Your one-stop solution for car maintenance</h1>

<p>

Choose your favourite mechanic and reserve your appointment in less than two minutes.

</p>

<div class="hero-features">

<div>

<i class="fa-solid fa-user-gear"></i>

<span>We have 5 Experienced Mechanics</span>

</div>

<div>

<i class="fa-solid fa-calendar-check"></i>

<span>Instant Booking</span>

</div>

</div>

</div>

<div class="hero-right">
    <img class="hero-img" src="https://images.unsplash.com/photo-1502877338535-766e1452684a?auto=format&fit=crop&w=1200&q=80" alt="Urban mechanic garage">
</div>

</section>

<!-- ================= STATS ================= -->

<section class="stats">

<div class="card">

<h2>5</h2>

<p>Experts</p>

</div>

<div class="card">

<h2>20</h2>

<p>Daily Slots</p>

</div>

<div class="card">

<h2>100%</h2>

<p>Online Booking</p>

</div>

</section>

<!-- ================= APPOINTMENT ================= -->

<section class="appointment">

<div class="appointment-info">

<h2>Why Choose Us?</h2>

<ul>

<li>✔ Experienced Senior Mechanics</li>

<li>✔ Modern Equipment</li>

<li>✔ Secure Appointment System</li>

<li>✔ Online Booking</li>

<li>✔ Trusted Workshop</li>

<li>✔ Friendly Support</li>

</ul>

</div>

<div class="appointment-form">

<h2>Book Appointment</h2>

<form id="appointmentForm" action="book.php" method="POST">

<div class="row">

<div class="input-box">

<label>Full Name</label>

<input type="text" name="client_name" id="client_name">

</div>

<div class="input-box">

<label>Phone</label>

<input type="text" name="phone" id="phone">

</div>

</div>

<div class="input-box">

<label>Address</label>

<textarea name="address" id="address"></textarea>

</div>

<div class="row">

<div class="input-box">

<label>License Number</label>

<input type="text" name="license_no" id="license_no">

</div>

<div class="input-box">

<label>Engine Number</label>

<input type="text" name="engine_no" id="engine_no">

</div>

</div>

<div class="row">

<div class="input-box">

<label>Appointment Date</label>

<input type="date" name="appointment_date" id="appointment_date">

</div>

<div class="input-box">

<label>Select Mechanic</label>
<select name="mechanic" id="mechanic">

<option value="">Select Appointment Date First</option>

</select>

<!-- <select name="mechanic" id="mechanic">

<option value="">Choose Mechanic</option>

<?php

$sql="SELECT * FROM mechanics";

$result=mysqli_query($conn,$sql);

while($row=mysqli_fetch_assoc($result))
{
?>

<option value="<?php echo $row['id']; ?>">

<?php echo $row['mechanic_name']; ?>

</option>

<?php
}
?>

</select> -->

</div>

</div>

<button>

<i class="fa-solid fa-car"></i>

Book Appointment

</button>

</form>

</div>

</section>

<!-- ================= FOOTER ================= -->

<footer>

<h3>GG_CarStation,Your trusted partner for car maintenance</h3>

<p> Contact us for any inquiries or support - 01701596396 </p>

</footer>

<script src="js/validation.js"></script>
<script src="js/loadMechanics.js"></script>

</body>

</html>