
<?php
session_start();
require_once "config/database.php";

// Get all published tours from the database.
$stmt = $pdo->query(
    "SELECT id, title, description, duration_days,
            price_per_person, currency, cover_image
     FROM trip_templates
     WHERE status = 'published'
     ORDER BY id"
);

$tours = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Travel Planner | Home</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<header class="navbar">

    <a class="logo" href="index.php">
        Travel Planner
    </a>

    <nav>
        <a href="index.php">Home</a>
        <a href="#tours">Tours</a>

        <?php if (isset($_SESSION["user_id"])): ?>

            <?php if (($_SESSION["role"] ?? "") === "admin"): ?>

                <a href="admin/dashboard.php">Admin Dashboard</a>

            <?php else: ?>

                <a href="user/my_reservations.php">
                    My Reservations
                </a>

                <a href="user/dashboard.php">Profile</a>

            <?php endif; ?>

            <a href="auth/logout.php">Logout</a>

        <?php else: ?>

            <a href="auth/login.php">Login</a>

        <?php endif; ?>

    </nav>

</header>

<section class="hero">

    <h1>Discover Your Next Adventure</h1>

    <p>
        Explore Europe with our carefully planned tour packages.
        Discover new cities, cultures and unforgettable experiences.
    </p>

    <a href="#tours" class="btn">Explore Tours</a>

</section>

<main class="container" id="tours">

    <h2 class="section-title">Available Tour Packages</h2>

    <?php if (empty($tours)): ?>

        <p>No tours available at the moment.</p>

    <?php else: ?>

        <div class="tour-grid">

            <?php foreach ($tours as $tour): ?>

                <article class="tour-card">

                    <?php if (!empty($tour["cover_image"])): ?>

                        <img
                            class="tour-image"
                            src="<?= htmlspecialchars(basename(dirname($tour["cover_image"])) . '/' . basename($tour["cover_image"])) ?>"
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

                        <p class="price">
                            <?= number_format((float)$tour["price_per_person"], 2) ?>
                            <?= htmlspecialchars($tour["currency"]) ?>
                        </p>

                        <p class="price-label">Per person</p>

                        <a class="btn"
                           href="user/tour_details.php?id=<?= (int)$tour["id"] ?>">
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
