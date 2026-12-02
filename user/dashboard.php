
<?php
session_start();

// Only customers can access this page.
if (
    !isset($_SESSION["user_id"]) ||
    ($_SESSION["role"] ?? "") !== "user"
) {
    header("Location: ../auth/login.php");
    exit;
}

require_once "../config/database.php";

$userId = $_SESSION["user_id"];
$firstName = $_SESSION["first_name"] ?? "Customer";

// Get reservation statistics for the current customer.
$stmt = $pdo->prepare(
    "SELECT
        COUNT(*) AS total,
        COUNT(CASE WHEN status = 'pending' THEN 1 END) AS pending,
        COUNT(CASE WHEN status = 'confirmed' THEN 1 END) AS confirmed
     FROM bookings
     WHERE user_id = ?"
);

$stmt->execute([$userId]);
$stats = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Profile | Travel Planner</title>

    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

<header class="navbar">

    <a class="logo" href="../index.php">
        Travel Planner
    </a>

    <nav>
        <a href="../index.php">Home</a>
        <a href="dashboard.php">Profile</a>
        <a href="tours.php">Tours</a>
        <a href="my_reservations.php">My Reservations</a>
        <a href="../auth/logout.php">Logout</a>
    </nav>

</header>

<main class="container">

    <section class="welcome-card">

        <h1>
            Welcome, <?= htmlspecialchars($firstName) ?>!
        </h1>

        <p>
            Ready for your next adventure?
            Explore our tours and manage your reservations.
        </p>

    </section>

    <div class="dashboard-grid">

        <div class="dashboard-card">

            <h2>Available Tours</h2>

            <p>
                Discover new destinations, explore tour packages
                and plan your next adventure.
            </p>

            <a href="tours.php" class="btn">
                Explore Tours
            </a>

        </div>

        <div class="dashboard-card">

            <h2>My Reservations</h2>

            <p>
                View your booking requests and track
                the current status of your reservations.
            </p>

            <a href="my_reservations.php" class="btn">
                View Reservations
            </a>

        </div>

    </div>

    <h2>Reservation Overview</h2>

    <div class="stats-grid">

        <div class="stat-card">

            <h2><?= (int)$stats["total"] ?></h2>
            <p>Total Reservations</p>

        </div>

        <div class="stat-card pending-stat">

            <h2><?= (int)$stats["pending"] ?></h2>
            <p>Pending</p>

        </div>

        <div class="stat-card confirmed-stat">

            <h2><?= (int)$stats["confirmed"] ?></h2>
            <p>Confirmed</p>

        </div>

    </div>

</main>

<footer>
    <p>&copy; 2026 Travel Planner. All rights reserved.</p>
</footer>

</body>
</html>
