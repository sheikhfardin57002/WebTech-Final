
<?php

function cleanInput($data) {
    return htmlspecialchars(trim(stripslashes($data)));
}

$errors = [];
$old = [];

// Check form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Collect form data
    $name = cleanInput($_POST["name"] ?? "");
    $email = cleanInput($_POST["email"] ?? "");
    $phone = cleanInput($_POST["phone"] ?? "");
    $dob = cleanInput($_POST["dob"] ?? "");
    $gender = cleanInput($_POST["gender"] ?? "");
    $address = cleanInput($_POST["address"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm_password = $_POST["confirm_password"] ?? "";

    // Store old values (never store passwords here)
    $old = [
        "name" => $name,
        "email" => $email,
        "phone" => $phone,
        "dob" => $dob,
        "gender" => $gender,
        "address" => $address
    ];

    // Name validation
    if (empty($name)) {
        $errors["name"] = "Name is required.";
    }

    // Email validation
    if (empty($email)) {
        $errors["email"] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "Invalid email format.";
    }

    // Phone validation
    if (empty($phone)) {
        $errors["phone"] = "Phone number is required.";
    } elseif (!preg_match("/^[0-9+\-\s]{7,20}$/", $phone)) {
        $errors["phone"] = "Invalid phone number.";
    }

    // Date of birth validation
    if (empty($dob)) {
        $errors["dob"] = "Date of birth is required.";
    } else {
        $date = DateTime::createFromFormat("Y-m-d", $dob);

        if (!$date || $date->format("Y-m-d") !== $dob ||
            $date > new DateTime("today")) {
            $errors["dob"] = "Enter a valid date of birth.";
        }
    }

    // Gender validation
    if (!in_array($gender, ["Male", "Female", "Other"], true)) {
        $errors["gender"] = "Please select a valid gender.";
    }

    // Address validation
    if (empty($address)) {
        $errors["address"] = "Address is required.";
    }

    // Password validation
    if (strlen($password) < 8) {
        $errors["password"] = "Password must be at least 8 characters.";
    }

    // Confirm password validation
    if ($password !== $confirm_password) {
        $errors["confirm_password"] = "Passwords do not match.";
    }

    // If errors exist, return to registration form
    if (!empty($errors)) {
        include "index.php";
        exit;
    }

    // If all validation passes
    header("Location: success.php");
    exit;

} else {
    header("Location: index.php");
    exit;
}

?>
