
<?php
session_start();
require_once "../config/database.php";

$tourId = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$tourId || $tourId < 1) {
    http_response_code(404);
    exit("Invalid tour.");
}

// Get published tour
$stmt = $pdo->prepare(
    "SELECT * FROM trip_templates
     WHERE id = ? AND status = 'published'"
);
$stmt->execute([$tourId]);
$tour = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$tour) {
    http_response_code(404);
    exit("Tour not found.");
}

// Get itinerary days
$stmt = $pdo->prepare(
    "SELECT id, day_number, title, description
     FROM template_days
     WHERE template_id = ?
     ORDER BY day_number"
);
$stmt->execute([$tourId]);
$days = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get activities for each itinerary day from template_activites table
// It matches activities with their respective days using JOIN.
// It sorts them based on the "activity_order" column.
// It groups the activities by day within the $activitiesByDay array.
$stmt = $pdo->prepare(
    "SELECT a.*
     FROM template_activities a
     JOIN template_days d
        ON a.template_day_id = d.id
     WHERE d.template_id = ?
     ORDER BY d.day_number, a.activity_order, a.id"
);

$stmt->execute([$tourId]);

$activities = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Group activities by day
$activitiesByDay = [];

foreach ($activities as $activity) {
    $activitiesByDay[$activity["template_day_id"]][] = $activity;
}

$error = "";
$success = "";

// Handle booking request
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (
        !isset($_SESSION["user_id"]) ||
        ($_SESSION["role"] ?? "") !== "user"
    ) {
        header("Location: ../auth/login.php");
        exit;
    }

    $travelers = filter_var(
        $_POST["number_of_travelers"] ?? null,
        FILTER_VALIDATE_INT
    );

    if ($travelers === false || $travelers < 1 || $travelers > 20) {
        $error = "Please enter a valid number of travelers (1-20).";
    } elseif (
        $tour["price_per_person"] === null ||
        (float)$tour["price_per_person"] < 0
    ) {
        $error = "This tour is not available for booking.";
    } else {
        $total = round(
            (float)$tour["price_per_person"] * $travelers,
            2
        );

        $stmt = $pdo->prepare(
            "INSERT INTO bookings
             (user_id, trip_id, template_id, quote_id,
              number_of_travelers, total_price, currency, status)
             VALUES (?, NULL, ?, NULL, ?, ?, ?, 'pending')"
        );

        $stmt->execute([
            $_SESSION["user_id"],
            $tourId,
            $travelers,
            $total,
            $tour["currency"]
        ]);

        $success = "Your booking request has been submitted!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($tour["title"]) ?></title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            color: #333;
        }

        header {
            background: #243b55;
            color: white;
            padding: 20px 40px;
        }

        header a {
            color: white;
            text-decoration: none;
        }

        .container {
            max-width: 900px;
            margin: 35px auto;
            padding: 0 20px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 25px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.07);
        }

        .tour-image {
            width: 100%;
            max-height: 380px;
            object-fit: cover;
            border-radius: 8px;
        }

        .price {
            color: #1769aa;
            font-size: 24px;
            font-weight: bold;
        }

        input {
            padding: 10px;
            width: 120px;
        }

        button {
            padding: 12px 20px;
            background: #243b55;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .success { color: green; }
        .error { color: red; }


.day-card {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 20px;
    margin-bottom: 20px;
}

.day-card h3 {
    color: #243b55;
    margin-top: 0;
}

.activity-item {
    background: white;
    border-left: 4px solid #243b55;
    border-radius: 5px;
    padding: 15px 20px;
    margin-top: 15px;
}

.activity-time {
    color: #1769aa;
    font-size: 14px;
    font-weight: bold;
}

.activity-item h4 {
    font-size: 18px;
    margin: 10px 0;
}

.activity-item p {
    color: #666;
    margin: 5px 0;
    line-height: 1.6;
}
.back-btn {
    display: inline-block;
    padding: 10px 18px;
    margin-bottom: 20px;
    background: white;
    color: #243b55;
    border: 1px solid #243b55;
    border-radius: 6px;
    text-decoration: none;
    font-size: 15px;
    font-weight: 500;
    transition: 0.2s;
}

.back-btn:hover {
    background: #243b55;
    color: white;
}

    </style>
</head>

<body>

<header>
    <h2>Travel Agency</h2>
</header>

<main class="container">

 <a href="tours.php" class="back-btn">
        &larr; Back to Tours
    </a>

    <div class="card">

        <?php if (!empty($tour["cover_image"])): ?>
            <img
                class="tour-image"
                src="<?= htmlspecialchars($tour["cover_image"]) ?>"
                alt="<?= htmlspecialchars($tour["title"]) ?>">
        <?php endif; ?>

        <h1><?= htmlspecialchars($tour["title"]) ?></h1>

        <p><?= nl2br(htmlspecialchars($tour["description"] ?? "")) ?></p>

        <p>Duration: <?= (int)$tour["duration_days"] ?> Days</p>

        <p class="price">
            <?= number_format((float)$tour["price_per_person"], 2) ?>
            <?= htmlspecialchars($tour["currency"]) ?>
            / person
        </p>

    </div>

 <!-- Here, we use two nested foreach loops. The first loop represents the days of the tour, while the second loop displays the activities for each respective day.-->

<div class="card">
    <h2>Daily Itinerary</h2>

    <?php if (empty($days)): ?>

        <p>The daily itinerary will be available soon.</p>

    <?php else: ?>

        <?php foreach ($days as $day): ?>

            <div class="day-card">

                <h3>
                    Day <?= (int)$day["day_number"] ?>:
                    <?= htmlspecialchars($day["title"] ?? "") ?>
                </h3>

                <p>
                    <?= htmlspecialchars($day["description"] ?? "") ?>
                </p>

                <?php if (!empty($activitiesByDay[$day["id"]])): ?>

                    <?php foreach ($activitiesByDay[$day["id"]] as $activity): ?>

                        <div class="activity-item">

                            <div class="activity-time">

                                <?= htmlspecialchars(substr($activity["start_time"] ?? "", 0, 5)) ?>

                                -

                                <?= htmlspecialchars(substr($activity["end_time"] ?? "", 0, 5)) ?>

                            </div>

                            <h4>
                                <?= htmlspecialchars($activity["title"]) ?>
                            </h4>

                            <p>
                                <?= htmlspecialchars($activity["description"] ?? "") ?>
                            </p>

                        </div>

                    <?php endforeach; ?>

                    <!-- -->
                <?php endif; ?>

            </div>

        <?php endforeach; ?>

    <?php endif; ?>

</div>


    <div class="card">
        <h2>Request Booking</h2>

        <?php if ($error): ?>
            <p class="error"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <?php if ($success): ?>
            <p class="success"><?= htmlspecialchars($success) ?></p>
        <?php endif; ?>

        <?php if (isset($_SESSION["user_id"]) &&
                  ($_SESSION["role"] ?? "") === "user"): ?>

            <?php if ($tour["price_per_person"] !== null): ?>
                <form method="POST">
                    <label for="travelers">Number of Travelers:</label>
                    <input
                        id="travelers"
                        type="number"
                        name="number_of_travelers"
                        value="1"
                        min="1"
                        max="20"
                        required>

                    <button type="submit">Request Booking</button>
                </form>
            <?php else: ?>
                <p>Booking is currently unavailable.</p>
            <?php endif; ?>

        <?php else: ?>
            <p>Please log in as a customer to request a booking.</p>
            <a href="../auth/login.php?redirect=<?= urlencode('../user/tour_details.php?id=' . $tourId) ?>">
                Login
            </a>
        <?php endif; ?>

    </div>

</main>
</body>
</html>
