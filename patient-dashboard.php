
<?php
session_start();

// Check whether the user is logged in
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

// Allow only patients
if ($_SESSION["role"] !== "patient") {
    header("Location: dashboard.php");
    exit;
}

$name = htmlspecialchars($_SESSION["name"]);
$email = htmlspecialchars($_SESSION["email"]);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MediCore - Patient Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h1>MediCore</h1>

    <h2>Welcome, <?php echo $name; ?>!</h2>

    <p>You have successfully logged in.</p>

    <hr>

    <h3>Your Account Information</h3>

    <p><strong>Name:</strong> <?php echo $name; ?></p>
    <p><strong>Email:</strong> <?php echo $email; ?></p>
    <p><strong>Role:</strong> Patient</p>

    <hr>

   <h3>Patient Dashboard</h3>
<p>Welcome to your patient account.</p>

<hr>

<h3>Appointment Management</h3>

<p>
    <a href="book-appointment.php">Book an Appointment</a>
</p>

<p>
    <a href="my-appointments.php">My Appointments</a>
</p>
    <a href="logout.php">Logout</a>
</div>

</body>
</html>
