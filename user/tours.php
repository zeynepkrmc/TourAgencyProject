
<?php
session_start();

require_once "../config/database.php";

$sql = "SELECT id, title, description, duration_days,
               price_per_person, currency, cover_image
        FROM trip_templates
        WHERE status = 'published'
        ORDER BY id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute();

$tours = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Available Tours | Travel Planner</title>

    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

<header class="navbar">

    <a class="logo" href="../index.php">
        Travel Planner
    </a>

    <nav>
        <a href="../index.php">Home</a>
        <a href="tours.php">Tours</a>

        <?php if (isset($_SESSION["user_id"])): ?>

            <?php if (($_SESSION["role"] ?? "") === "admin"): ?>

                <a href="../admin/dashboard.php">Admin Dashboard</a>

            <?php else: ?>

                <a href="dashboard.php">Profile</a>
                <a href="my_reservations.php">My Reservations</a>

            <?php endif; ?>

            <a href="../auth/logout.php">Logout</a>

        <?php else: ?>

            <a href="../auth/login.php">Login</a>
        <?php endif; ?>

    </nav>

</header>

<section class="page-banner">

    <h1>Explore Our Tours</h1>

    <p>
        Discover new destinations and choose your next adventure.
    </p>

</section>

<main class="container">

    <div class="section-header">

        <h2>Available Tours</h2>

        <span>
            <?= count($tours) ?> tours available
        </span>

    </div>

    <?php if (empty($tours)): ?>

        <p>No tours available at the moment.</p>

    <?php else: ?>

        <div class="tour-grid">

            <?php foreach ($tours as $tour): ?>

                <article class="tour-card">

                    <?php if (!empty($tour["cover_image"])): ?>

                        <img
                            class="tour-image"
                            src="<?= htmlspecialchars($tour["cover_image"]) ?>"
                            alt="<?= htmlspecialchars($tour["title"]) ?>">

                    <?php endif; ?>

                    <div class="tour-content">

                        <h3>
                            <?= htmlspecialchars($tour["title"]) ?>
                        </h3>

                        <p class="duration">
                            <?= (int)$tour["duration_days"] ?> Days
                        </p>

                        <p class="description">
                            <?= htmlspecialchars($tour["description"] ?? "") ?>
                        </p>

                        <?php if ($tour["price_per_person"] !== null): ?>

                            <p class="price">
                                <?= number_format((float)$tour["price_per_person"], 2) ?>
                                <?= htmlspecialchars($tour["currency"]) ?>
                            </p>

                            <p class="price-label">Per person</p>

                        <?php else: ?>

                            <p>Price currently unavailable.</p>

                        <?php endif; ?>

                        <a class="btn"
                           href="tour_details.php?id=<?= (int)$tour["id"] ?>">
                            View Details
                        </a>

                    </div>

                </article>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

</main>

<footer>
    <p>&copy; 2026 Travel Planner. All rights reserved.</p>
</footer>

</body>
</html>
