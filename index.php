
<?php
$errors = $errors ?? [];
$old = $old ?? [];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>MediCore - Patient Registration</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<div class="container">
    <h1>MediCore Patient Registration</h1>

    <form action="process.php" method="POST">

        <label>Full Name:</label>
        <input type="text" name="name"
        value="<?php echo htmlspecialchars($old["name"] ?? ""); ?>">
        <span class="error"><?php echo $errors["name"] ?? ""; ?></span>

        <br><br>

        <label>Email:</label>
        <input type="email" name="email"
        value="<?php echo htmlspecialchars($old["email"] ?? ""); ?>">
        <span class="error"><?php echo $errors["email"] ?? ""; ?></span>

        <br><br>

        <label>Phone:</label>
        <input type="text" name="phone"
        value="<?php echo htmlspecialchars($old["phone"] ?? ""); ?>">
        <span class="error"><?php echo $errors["phone"] ?? ""; ?></span>

        <br><br>

        <label>Date of Birth:</label>
        <input type="date" name="dob"
        value="<?php echo htmlspecialchars($old["dob"] ?? ""); ?>">
        <span class="error"><?php echo $errors["dob"] ?? ""; ?></span>

        <br><br>

        <label>Gender:</label>
        <select name="gender">
            <option value="">Select Gender</option>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
            <option value="Other">Other</option>
        </select>
        <span class="error"><?php echo $errors["gender"] ?? ""; ?></span>

        <br><br>

        <label>Address:</label>
        <textarea name="address"><?php
            echo htmlspecialchars($old["address"] ?? "");
        ?></textarea>
        <span class="error"><?php echo $errors["address"] ?? ""; ?></span>

        <br><br>

        <label>Password:</label>
        <input type="password" name="password">
        <span class="error"><?php echo $errors["password"] ?? ""; ?></span>

        <br><br>

        <label>Confirm Password:</label>
        <input type="password" name="confirm_password">
        <span class="error"><?php echo $errors["confirm_password"] ?? ""; ?></span>

        <br><br>

        <button type="submit">Register</button>

    </form>
</div>

</body>
</html>
