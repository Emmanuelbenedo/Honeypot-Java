<?php
session_start();
$conn = new mysqli("localhost", "root", "", "auth_demo");
$message = "";
$ip = $_SERVER["REMOTE_ADDR"];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Trop d'échecs récents ? -> direction le honeypot
    $q = $conn->prepare("SELECT COUNT(*) FROM login_attempts WHERE ip = ? AND attempted_at > NOW() - INTERVAL 10 MINUTE");
    $q->bind_param("s", $ip);
    $q->execute();
    $q->bind_result($count);
    $q->fetch();
    $q->close();

    if ($count >= 10) {
        header("Location: http://localhost:8081/login.php");
        exit;
    }

    $email = $_POST["email"] ?? "";
    $password = $_POST["password"] ?? "";

    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();

    if ($row && password_verify($password, $row["password"])) {
        $del = $conn->prepare("DELETE FROM login_attempts WHERE ip = ?");
        $del->bind_param("s", $ip);
        $del->execute();

        session_regenerate_id(true);
        $_SESSION["user"] = $row["email"];
        header("Location: index.php");
        exit;
    } else {
        $ins = $conn->prepare("INSERT INTO login_attempts (ip) VALUES (?)");
        $ins->bind_param("s", $ip);
        $ins->execute();
        $message = "Email or password are not valid.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Connexion</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Connexion</h2>

    <?php if ($message): ?>
        <p><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <form method="POST">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>

    <p>You don't have an account? <a href="register.php">Register here</a></p>
</body>
</html>