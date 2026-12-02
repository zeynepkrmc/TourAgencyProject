
<?php
session_start();

require_once '../config/database.php';

// Only logged-in customers can create trips
if (
    !isset($_SESSION['user_id']) ||
    ($_SESSION['role'] ?? null) !== 'user'
) {
    header("Location: ../auth/login.php");
    exit;
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $startDate = $_POST['start_date'] ?? '';
    $endDate = $_POST['end_date'] ?? '';
    $budget = $_POST['budget'] ?? '';

    if (empty($title) || empty($startDate) || empty($endDate)) {
        $message = "Please fill in all required fields.";

    } elseif (
        !DateTime::createFromFormat('!Y-m-d', $startDate) ||
        !DateTime::createFromFormat('!Y-m-d', $endDate) ||
        $endDate < $startDate
    ) {
        $message = "Please enter valid travel dates.";

    } elseif ($budget !== '' && (!is_numeric($budget) || $budget < 0)) {
        $message = "Please enter a valid budget.";

    } else {

        $stmt = $pdo->prepare(
            "INSERT INTO trips
            (user_id, title, description, start_date, end_date, budget)
            VALUES (?, ?, ?, ?, ?, ?)"
        );

        $stmt->execute([
            $_SESSION['user_id'],
            $title,
            $description,
            $startDate,
            $endDate,
            $budget === '' ? null : $budget
        ]);

        $message = "Trip created successfully!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Trip | Travel Planner</title>
</head>
<body>

    <h1>Create New Trip</h1>

    <?php if ($message): ?>
        <p><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <form method="POST">

        <label>Trip Title:</label><br>
        <input type="text" name="title" required>

        <br><br>

        <label>Description:</label><br>
        <textarea name="description"></textarea>

        <br><br>

        <label>Start Date:</label><br>
        <input type="date" name="start_date" required>

        <br><br>

        <label>End Date:</label><br>
        <input type="date" name="end_date" required>

        <br><br>

        <label>Budget (EUR):</label><br>
        <input type="number" name="budget" min="0" step="0.01">

        <br><br>

        <button type="submit">Create Trip</button>

    </form>

    <p>
        <a href="dashboard.php">Return to Home Page</a>
    </p>

</body>
</html>
