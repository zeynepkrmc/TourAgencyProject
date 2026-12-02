
<?php
session_start();

// Check admin authorization
if (
    !isset($_SESSION["user_id"]) ||
    ($_SESSION["role"] ?? "") !== "admin"
) {
    header("Location: ../auth/login.php");
    exit;
}

require_once "../config/database.php";

// Get day ID from URL
$dayId = filter_input(INPUT_GET, "day_id", FILTER_VALIDATE_INT);

if (!$dayId || $dayId < 1) {
    exit("Invalid day ID.");
}

// Get day and tour information
$stmt = $pdo->prepare(
    "SELECT
        d.id,
        d.template_id,
        d.day_number,
        d.title AS day_title,
        t.title AS tour_title
     FROM template_days d
     JOIN trip_templates t
        ON d.template_id = t.id
     WHERE d.id = ?"
);

$stmt->execute([$dayId]);
$day = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$day) {
    exit("Itinerary day not found.");
}

$error = "";

// Generate CSRF token
if (empty($_SESSION["activity_csrf_token"])) {
    $_SESSION["activity_csrf_token"] = bin2hex(random_bytes(32));
}

// Add new activity
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (!hash_equals(
        $_SESSION["activity_csrf_token"],
        $_POST["csrf_token"] ?? ""
    )) {
        exit("Invalid request.");
    }

    $title = trim($_POST["title"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $startTime = $_POST["start_time"] ?? "";
    $endTime = $_POST["end_time"] ?? "";

    $activityOrder = filter_var(
        $_POST["activity_order"] ?? null,
        FILTER_VALIDATE_INT
    );

    if (
        $title === "" ||
        !preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $startTime) ||
        !preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $endTime) ||
        $endTime <= $startTime ||
        $activityOrder === false ||
        $activityOrder < 1
    ) {
        $error = "Please enter valid activity information.";
    } else {

        // Check activity order
        $stmt = $pdo->prepare(
            "SELECT COUNT(*)
             FROM template_activities
             WHERE template_day_id = ?
             AND activity_order = ?"
        );

        $stmt->execute([$dayId, $activityOrder]);

        if ($stmt->fetchColumn() > 0) {

            $error = "This activity order already exists.";

        } else {

            try {

                $stmt = $pdo->prepare(
                    "INSERT INTO template_activities
                    (template_day_id, title, description,
                     start_time, end_time, activity_order)
                     VALUES (?, ?, ?, ?, ?, ?)"
                );

                $stmt->execute([
                    $dayId,
                    $title,
                    $description,
                    $startTime,
                    $endTime,
                    $activityOrder
                ]);

                header(
                    "Location: manage_activities.php?day_id="
                    . $dayId . "&added=1"
                );
                exit;

            } catch (PDOException $e) {

                $error = "The activity could not be added.";

            }
        }
    }
}

// Get existing activities for this day
$stmt = $pdo->prepare(
    "SELECT *
     FROM template_activities
     WHERE template_day_id = ?
     ORDER BY activity_order, id"
);

$stmt->execute([$dayId]);
$activities = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Calculate next activity order
$nextOrder = 1;

foreach ($activities as $activity) {
    $nextOrder = max(
        $nextOrder,
        (int)$activity["activity_order"] + 1
    );
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Manage Activities | Travel Planner</title>

    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

<header class="navbar">

    <a class="logo" href="dashboard.php">
        Travel Planner | Admin
    </a>

    <nav>
        <a href="dashboard.php">Dashboard</a>
        <a href="manage_tours.php">Manage Tours</a>
        <a href="reservations.php">Reservations</a>
        <a href="../auth/logout.php">Logout</a>
    </nav>

</header>

<main class="container activity-container">

    <a class="back-btn"
       href="add_itinerary.php?tour_id=<?= (int)$day["template_id"] ?>">
        &larr; Back to Itinerary
    </a>

    <h1>Manage Activities</h1>

    <h2><?= htmlspecialchars($day["tour_title"]) ?></h2>

    <p>
        Day <?= (int)$day["day_number"] ?>:
        <?= htmlspecialchars($day["day_title"]) ?>
    </p>

    <div class="admin-card">

        <h2>Add New Activity</h2>

        <?php if ($error): ?>
            <p class="error">
                <?= htmlspecialchars($error) ?>
            </p>
        <?php endif; ?>
            <!-- alert if the activity added successfully-->
        <?php if (($_GET["added"] ?? "") === "1"): ?>
            <p class="success">
                Activity added successfully!
            </p>
        <?php endif; ?>
        
<?php if (($_GET["deleted"] ?? "") === "1"): ?>
    <p class="success">
        Activity deleted successfully!
    </p>
<?php endif; ?>

<?php if (($_GET["delete_error"] ?? "") === "1"): ?>
    <p class="error">
        The activity could not be deleted.
    </p>
<?php endif; ?>


        <form method="POST" class="activity-form">

            <input type="hidden"
                   name="csrf_token"
                   value="<?= htmlspecialchars($_SESSION["activity_csrf_token"]) ?>">

            <label for="title">Activity Title</label>

            <input type="text"
                   id="title"
                   name="title"
                   required>

            <label for="description">Description</label>

            <textarea id="description"
                      name="description"
                      rows="4"></textarea>

            <div class="time-grid">

                <div>
                    <label for="start_time">Start Time</label>

                    <input type="time"
                           id="start_time"
                           name="start_time"
                           required>
                </div>

                <div>
                    <label for="end_time">End Time</label>

                    <input type="time"
                           id="end_time"
                           name="end_time"
                           required>
                </div>

            </div>

            <label for="activity_order">Activity Order</label>

            <input type="number"
                   id="activity_order"
                   name="activity_order"
                   min="1"
                   value="<?= $nextOrder ?>"
                   required>

            <button type="submit" class="btn">
                Add Activity
            </button>

        </form>

    </div>

    <div class="admin-card">

        <h2>Existing Activities (<?= count($activities) ?>)</h2>

        <?php if (empty($activities)): ?>

            <p>No activities added yet.</p>

        <?php else: ?>

            <?php foreach ($activities as $activity): ?>

                <div class="admin-activity-item">

                    <p class="activity-time">

                        <?= htmlspecialchars(substr($activity["start_time"] ?? "", 0, 5)) ?>

                        -

                        <?= htmlspecialchars(substr($activity["end_time"] ?? "", 0, 5)) ?>

                    </p>

                    <h3>
                        <?= (int)$activity["activity_order"] ?>.
                        <?= htmlspecialchars($activity["title"]) ?>
                    </h3>

                    <p>
                        <?= htmlspecialchars($activity["description"] ?? "") ?>
                    </p>

<div class="activity-actions">

    <a class="edit-btn"
       href="edit_activity.php?id=<?= (int)$activity["id"] ?>">
        Edit
    </a>

    <form method="POST"
          action="delete_activity.php"
          onsubmit="return confirm('Are you sure you want to delete this activity?');">

        <input type="hidden"
               name="activity_id"
               value="<?= (int)$activity["id"] ?>">

        <input type="hidden"
               name="csrf_token"
               value="<?= htmlspecialchars($_SESSION["activity_csrf_token"]) ?>">

        <button type="submit" class="delete-btn">
            Delete
        </button>

    </form>

</div>


                </div>

            <?php endforeach; ?>

        <?php endif; ?>

    </div>

</main>

<footer>
    <p>&copy; 2026 Travel Planner. All rights reserved.</p>
</footer>

</body>
</html>
