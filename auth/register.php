<?php

session_start();

require_once '../config/database.php';

$message = '';

// Generate CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $firstName = trim((string) filter_input(
        INPUT_POST, 'first_name'
    ));

    $lastName = trim((string) filter_input(
        INPUT_POST, 'last_name'
    ));

    $email = trim((string) filter_input(
        INPUT_POST, 'email'
    ));

    $password = (string) filter_input(
        INPUT_POST, 'password'
    );

    $csrfToken = $_POST['csrf_token'] ?? '';

    // CSRF validation
    if (
        !is_string($csrfToken) ||
        !hash_equals($_SESSION['csrf_token'], $csrfToken)
    ) {

        $message = "Invalid security token. Please refresh the page.";

    // Empty field validation
    } elseif (
        $firstName === '' ||
        $lastName === '' ||
        $email === '' ||
        $password === ''
    ) {

        $message = "Please fill in all fields.";

    // Name length validation
    } elseif (
        mb_strlen($firstName, 'UTF-8') > 50 ||
        mb_strlen($lastName, 'UTF-8') > 50
    ) {

        $message = "Names cannot exceed 50 characters.";

    // Name validation
    } elseif (
        !preg_match("/^\p{L}[\p{L}\p{M}]*(?:[ '\x{2019}-]\p{L}[\p{L}\p{M}]*)*$/u", $firstName) ||
        !preg_match("/^\p{L}[\p{L}\p{M}]*(?:[ '\x{2019}-]\p{L}[\p{L}\p{M}]*)*$/u", $lastName)
    ) {

        $message = "Please enter a valid first and last name.";

    // Email validation
    } elseif (
        strlen($email) > 254 ||
        !filter_var($email, FILTER_VALIDATE_EMAIL)
    ) {

        $message = "Please enter a valid email address.";

    // Password length validation
    } elseif (mb_strlen($password, 'UTF-8') < 8) {

        $message = "Password must contain at least 8 characters.";

    } elseif (strlen($password) > 72) {

        $message = "Password is too long.";

    } elseif (strpos($password, "\0") !== false) {

        $message = "Password contains an invalid character.";

    } else {

        // Check whether the email is already registered
        $check = $pdo->prepare(
            "SELECT id FROM users WHERE email = ?"
        );

        $check->execute([$email]);

        if ($check->fetch()) {

            $message = "This email address is already registered.";

        } else {

            // Secure password hashing
            $passwordHash = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            // Prepared statement prevents SQL injection
            $stmt = $pdo->prepare(
                "INSERT INTO users
                (first_name, last_name, email, password_hash)
                VALUES (?, ?, ?, ?)"
            );

            $stmt->execute([
                $firstName,
                $lastName,
                $email,
                $passwordHash
            ]);

            $message = "Registration successful!";

            // Generate a new token after successful registration
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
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

    <title>Register | Travel Agency</title>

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

        <h1>Create Account</h1>

        <p class="subtitle">
            Join us and start exploring new destinations.
        </p>

        <?php if (!empty($message)): ?>

            <div class="message <?= $message === 'Registration successful!' ? 'success' : 'error' ?>">

                <?= htmlspecialchars($message) ?>

            </div>

        <?php endif; ?>

        <form method="POST">

<input
    type="hidden"
    name="csrf_token"
    value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>"
>

            <div class="name-row">

                <div class="form-group">

                    <label for="first_name">First Name</label>

                    <input  type="text"
                            id="first_name"
                            name="first_name"
                            placeholder="First name"
                            autocomplete="given-name"
                            maxlength="50"
                            required
                        >

                </div>

                <div class="form-group">

                    <label for="last_name">Last Name</label>

                    <input  type="text"
                            id="last_name"
                            name="last_name"
                            placeholder="Last name"
                            autocomplete="family-name"
                            maxlength="50"
                            required
                        >

                </div>

            </div>

            <div class="form-group">

                <label for="email">Email Address</label>

                <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="Enter your email"
                        autocomplete="email"
                        maxlength="254"
                        required
                    >

            </div>

            <div class="form-group">

                <label for="password">Password</label>

                <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Create a password"
                        autocomplete="new-password"
                        minlength="8"
                        maxlength="72"
                        required
                    >

                    <small class="password-hint">
                        Password must contain at least 8 characters.
                    </small>

            </div>

            <button type="submit" class="auth-btn">
                Register
            </button>

        </form>

        <p class="auth-footer">
            Already have an account?
            <a href="login.php">Login</a>
        </p>

    </div>

</main>

</body>
</html>