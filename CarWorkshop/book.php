<?php
// ==========================================
// Car Workshop Appointment System
// book.php
// Handles appointment booking
// ==========================================

// Include database connection
include 'includes/db.php';

// ------------------------------------------
// Prevent direct access
// ------------------------------------------
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: index.php");
    exit();
}

// ------------------------------------------
// Get Form Data
// ------------------------------------------
$client_name      = trim($_POST['client_name']);
$address          = trim($_POST['address']);
$phone            = trim($_POST['phone']);
$license_no       = trim($_POST['license_no']);
$engine_no        = trim($_POST['engine_no']);
$appointment_date = $_POST['appointment_date'];
$mechanic_id      = $_POST['mechanic'];

// ------------------------------------------
// Server-side Validation
// ------------------------------------------
if (
    empty($client_name) ||
    empty($address) ||
    empty($phone) ||
    empty($license_no) ||
    empty($engine_no) ||
    empty($appointment_date) ||
    empty($mechanic_id)
) {
    die("All fields are required.");
}

// Phone validation
if (!preg_match('/^[0-9]{11}$/', $phone)) {
    die("Phone number must contain exactly 11 digits.");
}

// Engine number validation
if (!preg_match('/^[0-9]+$/', $engine_no)) {
    die("Engine number must contain only numbers.");
}

// Prevent past dates
$today = date("Y-m-d");

if ($appointment_date < $today) {
    die("Appointment date cannot be in the past.");
}

// ------------------------------------------
// Check Duplicate Appointment
// One phone number cannot book twice
// on the same date
// ------------------------------------------

$duplicate_sql = "
SELECT id
FROM appointments
WHERE phone = ?
AND appointment_date = ?
";

$stmt = mysqli_prepare($conn, $duplicate_sql);

mysqli_stmt_bind_param(
    $stmt,
    "ss",
    $phone,
    $appointment_date
);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) > 0) {

    die("You already have an appointment on this date.");

}

mysqli_stmt_close($stmt);

// ------------------------------------------
// Check Mechanic Capacity
// Maximum 4 appointments per day
// ------------------------------------------

$capacity_sql = "
SELECT COUNT(*) AS total
FROM appointments
WHERE mechanic_id = ?
AND appointment_date = ?
";

$stmt = mysqli_prepare($conn, $capacity_sql);

mysqli_stmt_bind_param(
    $stmt,
    "is",
    $mechanic_id,
    $appointment_date
);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$row = mysqli_fetch_assoc($result);

if ($row['total'] >= 4) {

    die("Sorry! This mechanic is fully booked on this date.");

}

mysqli_stmt_close($stmt);

// ------------------------------------------
// Insert Appointment
// ------------------------------------------

$insert_sql = "
INSERT INTO appointments
(
client_name,
address,
phone,
license_no,
engine_no,
appointment_date,
mechanic_id
)

VALUES
(
?,
?,
?,
?,
?,
?,
?
)
";

$stmt = mysqli_prepare($conn, $insert_sql);

mysqli_stmt_bind_param(
    $stmt,
    "ssssssi",
    $client_name,
    $address,
    $phone,
    $license_no,
    $engine_no,
    $appointment_date,
    $mechanic_id
);

if (mysqli_stmt_execute($stmt)) {

    mysqli_stmt_close($stmt);

    mysqli_close($conn);

    header("Location: success.php");

    exit();

} else {

    echo "<h2>Database Error!</h2>";
    echo "<p>" . mysqli_error($conn) . "</p>";

}

mysqli_stmt_close($stmt);

mysqli_close($conn);

?>