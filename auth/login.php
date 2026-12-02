<?php

session_start();

require_once '../config/database.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {

        $message = "Please fill in all fields.";

    } else {

        $stmt = $pdo->prepare(
            "SELECT * FROM users WHERE email = ?"
        );

        $stmt->execute([$email]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (
            $user &&
            password_verify($password, $user['password_hash'])
        ) {

            // Save user information in session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['first_name'] = $user['first_name'];
            $_SESSION['role'] = $user['role'];

            // Redirect according to role
            // This check should run after the 
            // password has been verified and
            //  the session information has been created.
            // if ($user['role'] === 'admin') {

            //     header(
            //         "Location: ../admin/dashboard.php"
            //     );

            // } else {

            //     header(
            //         "Location: ../user/dashboard.php"
            //     );
            // }

            // exit;
            //This code only redirects to the tour detail 
            // page that we have authorized. This also prevents 
            // redirection to any external address provided by the user.
            if ($user["role"] === "admin") {
                 header("Location: ../admin/dashboard.php");
            } else {
                  $redirect = $_GET["redirect"] ?? "";

            if (preg_match(
                '~^\.\./user/tour_details\.php\?id=[1-9][0-9]*$~',
                $redirect
            )) {
                header("Location: " . $redirect);
            } else {
                header("Location: ../user/dashboard.php");
            }
        }

        exit;

        } else {

            $message = "Email or password is incorrect.";
        }
    }
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Login | Travel Agency</title>

    <link rel="stylesheet" href="../css/auth.css">
</head>

<body>

<header>
    <h2>Travel Agency</h2>

    <nav>
        <a href="../index.php">Home</a>
        <a href="../user/tours.php">Available Tours</a>
    </nav>
</header>

<main class="auth-container">

    <div class="auth-card">

        <h1>Welcome Back</h1>

        <p class="subtitle">
            Sign in to your account and discover your next adventure.
        </p>

        <?php if (!empty($message)): ?>

            <div class="message error">
                <?= htmlspecialchars($message) ?>
            </div>

        <?php endif; ?>

        <form method="POST">

            <div class="form-group">

                <label for="email">Email Address</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Enter your email"
                    autocomplete="email"
                    required
                >

            </div>

            <div class="form-group">

                <label for="password">Password</label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Enter your password"
                    autocomplete="current-password"
                    required
                >

            </div>

            <button type="submit" class="auth-btn">
                Login
            </button>

        </form>

        <p class="auth-footer">
            Don't have an account?
            <a href="register.php">Register</a>
        </p>

    </div>

</main>

</body>
</html>