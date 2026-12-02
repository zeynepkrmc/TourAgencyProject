
<?php
require_once "../config/database.php";

$error = "";
$success = "";

// Check if an admin already exists
$stmt = $pdo->query(
    "SELECT COUNT(*) FROM users WHERE role = 'admin'"
);
$adminExists = $stmt->fetchColumn() > 0;

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if ($adminExists) {
        $error = "Admin registration is closed.";
    } else {
        $firstName = trim($_POST["first_name"] ?? "");
        $lastName = trim($_POST["last_name"] ?? "");
        $email = trim($_POST["email"] ?? "");
        $password = $_POST["password"] ?? "";

        if (
            $firstName === "" ||
            $lastName === "" ||
            !filter_var($email, FILTER_VALIDATE_EMAIL) ||
            strlen($password) < 8
        ) {
            $error = "Enter valid information and a password of at least 8 characters.";
        } else {
            try {
                $passwordHash = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

                $sql = "INSERT INTO users
                        (first_name, last_name, email, password_hash, role)
                        VALUES (?, ?, ?, ?, 'admin')";

                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    $firstName,
                    $lastName,
                    $email,
                    $passwordHash
                ]);

                $success = "Admin account created. You can now log in.";
                $adminExists = true;

            } catch (PDOException $e) {
                $error = "Registration failed. The email may already be in use.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Registration</title>
</head>
<body>

<h1>Admin Registration</h1>

<?php if ($error): ?>
    <p style="color:red;">
        <?= htmlspecialchars($error) ?>
    </p>
<?php endif; ?>

<?php if ($success): ?>
    <p style="color:green;">
        <?= htmlspecialchars($success) ?>
    </p>
<?php endif; ?>

<?php if (!$adminExists): ?>
    <form method="POST">
        <input type="text" name="first_name"
               placeholder="First Name" required>

        <input type="text" name="last_name"
               placeholder="Last Name" required>

        <input type="email" name="email"
               placeholder="Email" required>

        <input type="password" name="password"
               placeholder="Password" minlength="8" required>

        <button type="submit">Register Admin</button>
    </form>
<?php endif; ?>

<p><a href="../auth/login.php">Go to Login</a></p>

</body>
</html>
