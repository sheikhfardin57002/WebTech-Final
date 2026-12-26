
<?php
session_start();
require_once "db.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "patient") {
    header("Location: login.php");
    exit;
}

$patient_id = (int) $_SESSION["user_id"];

$sql = "SELECT
            a.id,
            d.department_name,
            u.full_name AS doctor_name,
            a.appointment_date,
            a.appointment_time,
            a.reason,
            a.status
        FROM appointments a
        JOIN departments d ON a.department_id = d.id
        JOIN users u ON a.doctor_id = u.id
        WHERE a.patient_id = ?
        ORDER BY a.appointment_date DESC, a.id DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $patient_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>MediCore - My Appointments</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h1>MediCore</h1>
    <h2>My Appointments</h2>

    <?php if ($result->num_rows > 0): ?>

    <table border="1" cellpadding="10">
        <tr>
            <th>ID</th>
            <th>Department</th>
            <th>Doctor</th>
            <th>Date</th>
            <th>Time</th>
            <th>Reason</th>
            <th>Status</th>
        </tr>

        <?php while ($appointment = $result->fetch_assoc()): ?>
        <tr>
            <td><?php echo (int)$appointment["id"]; ?></td>
            <td><?php echo htmlspecialchars($appointment["department_name"]); ?></td>
            <td><?php echo htmlspecialchars($appointment["doctor_name"]); ?></td>
            <td><?php echo htmlspecialchars($appointment["appointment_date"]); ?></td>
            <td><?php echo htmlspecialchars($appointment["appointment_time"]); ?></td>
            <td><?php echo htmlspecialchars($appointment["reason"] ?? ""); ?></td>
            <td><?php echo htmlspecialchars($appointment["status"]); ?></td>
        </tr>
        <?php endwhile; ?>
    </table>

    <?php else: ?>
        <p>You have no appointments yet.</p>
    <?php endif; ?>

    <p><a href="book-appointment.php">Book Another Appointment</a></p>
    <p><a href="patient-dashboard.php">Back to Dashboard</a></p>
    <p><a href="logout.php">Logout</a></p>
</div>

</body>
</html>

<?php
$stmt->close();
$conn->close();
?>
