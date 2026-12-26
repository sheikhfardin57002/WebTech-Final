
<?php
session_start();
require_once "db.php";

// Only doctors can update appointments
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "doctor") {
    header("Location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: doctor-appointments.php");
    exit;
}

$doctor_id = (int) $_SESSION["user_id"];
$appointment_id = filter_input(INPUT_POST, "appointment_id", FILTER_VALIDATE_INT);
$status = $_POST["status"] ?? "";

// Only these status changes are allowed
$allowed_statuses = ["Approved", "Cancelled"];

if (!$appointment_id || !in_array($status, $allowed_statuses, true)) {
    die("Invalid appointment information.");
}

// Update only appointments assigned to this doctor
$sql = "UPDATE appointments
        SET status = ?
        WHERE id = ?
        AND doctor_id = ?
        AND status = 'Pending'";

$stmt = $conn->prepare($sql);
$stmt->bind_param("sii", $status, $appointment_id, $doctor_id);
$stmt->execute();

if ($stmt->affected_rows === 1) {
    header("Location: doctor-appointments.php?updated=1");
    exit;
}

echo "Appointment was not updated. It may already have been processed.";
echo '<p><a href="doctor-appointments.php">Go Back</a></p>';

$stmt->close();
$conn->close();
?>
