
<?php
session_start();
require_once "db.php";

$error = "";
$email = "";

function redirectByRole($role) {
    switch ($role) {
        case "patient":
            header("Location: patient-dashboard.php");
            break;
        case "doctor":
            header("Location: doctor-dashboard.php");
            break;
        case "receptionist":
            header("Location: receptionist-dashboard.php");
            break;
        case "admin":
            header("Location: admin-dashboard.php");
            break;
        default:
            header("Location: login.php");
            exit;
    }
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $remember = isset($_POST["remember"]);

    if (empty($email) || empty($password)) {
        $error = "Please enter your email and password.";
    } else {

        $sql = "SELECT id, full_name, email, password, role
                FROM users WHERE email = ? LIMIT 1";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();

        $result = $stmt->get_result();

        if ($result->num_rows === 1) {

            $user = $result->fetch_assoc();

            if (password_verify($password, $user["password"])) {

                session_regenerate_id(true);

                $_SESSION["user_id"] = $user["id"];
                $_SESSION["name"] = $user["full_name"];
                $_SESSION["email"] = $user["email"];
                $_SESSION["role"] = $user["role"];

                // Create Remember Me cookie
                if ($remember) {

                    $selector = bin2hex(random_bytes(16));
                    $token = bin2hex(random_bytes(32));
                    $tokenHash = hash("sha256", $token);

                    $expires = time() + (30 * 24 * 60 * 60);
                    $expiresAt = date("Y-m-d H:i:s", $expires);

                    $stmtToken = $conn->prepare(
                        "INSERT INTO remember_tokens
                        (user_id, selector, token_hash, expires_at)
                        VALUES (?, ?, ?, ?)"
                    );

                    $stmtToken->bind_param(
                        "isss",
                        $user["id"],
                        $selector,
                        $tokenHash,
                        $expiresAt
                    );

                    $stmtToken->execute();
                    $stmtToken->close();

                    setcookie("remember_me", $selector . ":" . $token, [
                        "expires" => $expires,
                        "path" => "/MediCore/",
                        "httponly" => true,
                        "secure" => !empty($_SERVER["HTTPS"])
                            && $_SERVER["HTTPS"] !== "off",
                        "samesite" => "Lax"
                    ]);
                }

                redirectByRole($user["role"]);

            } else {
                $error = "Invalid email or password.";
            }

        } else {
            $error = "Invalid email or password.";
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MediCore - Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h1>MediCore</h1>
    <h2>Login to Your Account</h2>

    <?php if (!empty($error)): ?>
        <p style="color: red;">
            <?php echo htmlspecialchars($error, ENT_QUOTES, "UTF-8"); ?>
        </p>
    <?php endif; ?>

    <form method="POST" action="login.php">

        <label>Email Address</label>
        <input
            type="email"
            name="email"
            value="<?php echo htmlspecialchars($email, ENT_QUOTES, "UTF-8"); ?>"
            required
        >

        <label>Password</label>
        <input
            type="password"
            name="password"
            required
        >

        <label>
            <input type="checkbox" name="remember" value="1">
            Remember Me
        </label>

        <br><br>

        <button type="submit">Login</button>

    </form>

    <p>
        Don't have an account?
        <a href="patient-registration/index.php">Register here</a>
    </p>

</div>

</body>
</html>
