<?php

session_start();

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

include '../includes/db.php';

$sql = "
SELECT
    appointments.id,
    appointments.client_name,
    appointments.phone,
    appointments.license_no,
    appointments.appointment_date,
    mechanics.mechanic_name
FROM appointments
INNER JOIN mechanics
    ON appointments.mechanic_id = mechanics.id
ORDER BY appointments.appointment_date ASC
";

$result = mysqli_query($conn, $sql);

if(!$result){
    die("Database Query Failed: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        body {
            padding: 20px;
        }
        .admin-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }
        .admin-header h1 {
            margin: 0;
            font-size: 32px;
        }
        .admin-header a {
            padding: 10px 18px;
            background: #2563eb;
            color: #fff;
            border-radius: 8px;
            text-decoration: none;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,.08);
        }
        th, td {
            padding: 16px 18px;
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
        }
        th {
            background: #0f172a;
            color: #fff;
            font-weight: 600;
        }
        tr:hover td {
            background: #f8fafc;
        }
        a.edit-link {
            color: #2563eb;
            text-decoration: none;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="admin-header">
        <h1>Car Workshop Admin Dashboard</h1>
        <a href="logout.php">Logout</a>
    </div>
    <table>
        <tr>
            <th>Name</th>
            <th>Phone</th>
            <th>Car License</th>
            <th>Date</th>
            <th>Mechanic</th>
            <th>Action</th>
        </tr>
        <?php while($row = mysqli_fetch_assoc($result)): ?>
        <tr>
            <td><?php echo htmlspecialchars($row['client_name']); ?></td>
            <td><?php echo htmlspecialchars($row['phone']); ?></td>
            <td><?php echo htmlspecialchars($row['license_no']); ?></td>
            <td><?php echo htmlspecialchars($row['appointment_date']); ?></td>
            <td><?php echo htmlspecialchars($row['mechanic_name']); ?></td>
            <td><a class="edit-link" href="edit.php?id=<?php echo $row['id']; ?>">Edit</a></td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
