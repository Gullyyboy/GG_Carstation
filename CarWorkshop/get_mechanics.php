<?php
include 'includes/db.php';

if (!isset($_GET['date'])) {
    exit();
}

$date = $_GET['date'];

$sql = "
SELECT
    mechanics.id,
    mechanics.mechanic_name,
    (
        SELECT COUNT(*)
        FROM appointments
        WHERE appointments.mechanic_id = mechanics.id
        AND appointments.appointment_date = '$date'
    ) AS booked
FROM mechanics
ORDER BY mechanic_name
";

$result = mysqli_query($conn, $sql);

while ($row = mysqli_fetch_assoc($result)) {

    $remaining = 4 - $row['booked'];

    if ($remaining <= 0) {

        echo "<option value='' disabled>";

        echo $row['mechanic_name']." (FULL)";

        echo "</option>";

    } else {

        echo "<option value='".$row['id']."'>";

        echo $row['mechanic_name']." (".$remaining." Slots Left)";

        echo "</option>";

    }

}
?>