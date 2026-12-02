<?php
// This file is for user, with this file user can list all of their trips.
?>


<?php
session_start();

require_once '../config/database.php';

// Check user login
if (
    !isset($_SESSION['user_id']) ||
    ($_SESSION['role'] ?? null) !== 'user'
) {
    header("Location: ../auth/login.php");
    exit;
}

// Get only this user's trips
$stmt = $pdo->prepare(
    "SELECT * FROM trips
     WHERE user_id = ?
     ORDER BY created_at DESC, id DESC"
);

$stmt->execute([$_SESSION['user_id']]);

$trips = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Trips | Travel Planner</title>
</head>
<body>

    <h1>My Trips</h1>

    <hr>

    <?php if (empty($trips)): ?>

        <p>You haven't created any trips yet.</p>

    <?php else: ?>

        <?php foreach ($trips as $trip): ?>

            <h2>
                <?php echo htmlspecialchars($trip['title']); ?>
            </h2>

            <p>
                Description:
                <?php echo htmlspecialchars($trip['description'] ?? ''); ?>
            </p>

            <p>
                Start Date:
                <?php echo htmlspecialchars($trip['start_date']); ?>
            </p>

            <p>
                End Date:
                <?php echo htmlspecialchars($trip['end_date']); ?>
            </p>

            <p>
                Budget:
                <?php
                echo $trip['budget'] !== null
                    ? htmlspecialchars($trip['budget'] . ' ' . $trip['currency'])
                    : 'Not specified';
                ?>
            </p>

            <p>
                Status:
                <?php echo htmlspecialchars($trip['status']); ?>
            </p>

            <hr>

        <?php endforeach; ?>

    <?php endif; ?>


     <a href="dashboard.php">Return to Home Page</a>
    <br><br>

    <a href="create_trip.php">Create New Trip</a>

</body>
</html>
