
<?php

require_once "../config/db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["full_name"]);
    $email = trim($_POST["email"]);
    $phone = trim($_POST["phone"]);
    $dob = $_POST["dob"];
    $gender = $_POST["gender"];
    $address = trim($_POST["address"]);
    $password = $_POST["password"];
    $confirmPassword = $_POST["confirm_password"];

    if (
        empty($name) || empty($email) ||
        empty($phone) || empty($dob) ||
        empty($gender) || empty($address) ||
        empty($password)
    ) {
        die("Please fill in all fields.");
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Invalid email address.");
    }

    if (strlen($password) < 8) {
        die("Password must contain at least 8 characters.");
    }

    if ($password !== $confirmPassword) {
        die("Passwords do not match.");
    }

    $hashedPassword = password_hash(
        $password,
        PASSWORD_DEFAULT
    );

    try {

        $sql = "INSERT INTO users
        (full_name, email, phone, dob, gender, address, password)
        VALUES (?, ?, ?, ?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);

        $stmt->execute([
            $name,
            $email,
            $phone,
            $dob,
            $gender,
            $address,
            $hashedPassword
        ]);

        header("Location: ../login.html?registered=1");
        exit();

    } catch (PDOException $e) {

        if ($e->getCode() == "23000") {
            die("This email is already registered.");
        }

        die("Registration failed. Please try again.");

    }

}

?>
