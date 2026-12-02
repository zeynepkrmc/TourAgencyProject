<?php

// This page retrieves reservations 
// based on the user_id of the logged-in customer. It does not display reservations 
// belonging to other customers.
session_start();

if (
    !isset($_SESSION["user_id"]) ||
    ($_SESSION["role"] ?? "") !== "user"
) {
    header("Location: ../auth/login.php");
    exit;
}

require_once "../config/database.php";

// Get only the logged-in customer's reservations
$sql = "SELECT
            b.id,
            b.number_of_travelers,
            b.total_price,
            b.currency,
            b.status,
            b.created_at,
            t.title AS tour_title,
            t.duration_days
        FROM bookings b
        JOIN trip_templates t ON b.template_id = t.id
        WHERE b.user_id = ?
        ORDER BY b.created_at DESC, b.id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute([$_SESSION["user_id"]]);

$reservations = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Reservations</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            color: #333;
        }

       header {
    background: #243b55;
    color: white;
    padding: 22px 40px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    flex-wrap: wrap;
}

header h2 {
    margin: 0;
    font-size: 24px;
}

header nav {
    display: flex;
    align-items: center;
    gap: 25px;
    flex-wrap: wrap;
}

header a {
    color: white;
    text-decoration: none;
    font-size: 16px;
}

header a:hover {
    text-decoration: underline;
}
        .container {
            max-width: 1000px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .reservation {
            background: white;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }

        .reservation h2 {
            margin-top: 0;
        }

        .status {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 5px;
            font-weight: bold;
            text-transform: capitalize;
        }

        .pending {
            background: #fff3cd;
            color: #856404;
        }

        .confirmed {
            background: #d4edda;
            color: #155724;
        }

        .cancelled {
            background: #f8d7da;
            color: #721c24;
        }

        .completed {
            background: #dbeafe;
            color: #1e40af;
        }
    </style>
</head>
<body>

<header>
    <h2>Travel Agency</h2>

    <nav>
        <a href="dashboard.php">Profile</a>
        <a href="tours.php">Available Tours</a>
        <a href="../auth/logout.php">Logout</a>
    </nav>
</header>

<main class="container">

    <h1>My Reservations</h1>
    <p>Track your tour booking requests here.</p>

    <?php if (empty($reservations)): ?>

        <p>You have no reservations yet.</p>
        <a href="tours.php">Explore Tours</a>

    <?php else: ?>

        <?php foreach ($reservations as $reservation): ?>

            <div class="reservation">

                <h2>
                    <?= htmlspecialchars($reservation["tour_title"]) ?>
                </h2>

                <p>
                    <strong>Duration:</strong>
                    <?= (int)$reservation["duration_days"] ?> Days
                </p>

                <p>
                    <strong>Travelers:</strong>
                    <?= (int)$reservation["number_of_travelers"] ?>
                </p>

                <p>
                    <strong>Total Price:</strong>
                    <?= number_format((float)$reservation["total_price"], 2) ?>
                    <?= htmlspecialchars($reservation["currency"]) ?>
                </p>

                <p>
                    <strong>Booking Date:</strong>
                    <?= htmlspecialchars($reservation["created_at"]) ?>
                </p>

                <p>
                    <strong>Status:</strong>
                    <span class="status <?= htmlspecialchars($reservation["status"]) ?>">
                        <?= htmlspecialchars($reservation["status"]) ?>
                    </span>
                </p>

            </div>

        <?php endforeach; ?>

    <?php endif; ?>

</main>

</body>
</html>
