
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

// Get activity ID
$activityId = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$activityId || $activityId < 1) {
    exit("Invalid activity ID.");
}

// Get activity, day and tour information
$stmt = $pdo->prepare(
    "SELECT
        a.*,
        d.day_number,
        d.title AS day_title,
        t.title AS tour_title
     FROM template_activities a
     JOIN template_days d
        ON a.template_day_id = d.id
     JOIN trip_templates t
        ON d.template_id = t.id
     WHERE a.id = ?"
);

$stmt->execute([$activityId]);
$activity = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$activity) {
    exit("Activity not found.");
}

$dayId = (int)$activity["template_day_id"];
$error = "";

// Generate CSRF token
if (empty($_SESSION["activity_csrf_token"])) {
    $_SESSION["activity_csrf_token"] = bin2hex(random_bytes(32));
}

// Update activity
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

        // Check duplicate activity order
        $stmt = $pdo->prepare(
            "SELECT COUNT(*)
             FROM template_activities
             WHERE template_day_id = ?
             AND activity_order = ?
             AND id != ?"
        );

        $stmt->execute([
            $dayId,
            $activityOrder,
            $activityId
        ]);

        if ($stmt->fetchColumn() > 0) {

            $error = "This activity order already exists.";

        } else {

            try {

                $stmt = $pdo->prepare(
                    "UPDATE template_activities
                     SET title = ?,
                         description = ?,
                         start_time = ?,
                         end_time = ?,
                         activity_order = ?
                     WHERE id = ?"
                );

                $stmt->execute([
                    $title,
                    $description,
                    $startTime,
                    $endTime,
                    $activityOrder,
                    $activityId
                ]);

                header(
                    "Location: manage_activities.php?day_id="
                    . $dayId . "&updated=1"
                );
                exit;

            } catch (PDOException $e) {

                $error = "The activity could not be updated.";

            }
        }
    }

    // Preserve entered values if validation fails
    $activity["title"] = $title;
    $activity["description"] = $description;
    $activity["start_time"] = $startTime;
    $activity["end_time"] = $endTime;
    $activity["activity_order"] = $_POST["activity_order"] ?? "";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Edit Activity | Travel Planner</title>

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
       href="manage_activities.php?day_id=<?= $dayId ?>">
        &larr; Back to Activities
    </a>

    <h1>Edit Activity</h1>

    <h2>
        <?= htmlspecialchars($activity["tour_title"]) ?>
    </h2>

    <p>
        Day <?= (int)$activity["day_number"] ?>:
        <?= htmlspecialchars($activity["day_title"]) ?>
    </p>

    <div class="admin-card">

        <?php if ($error): ?>
            <p class="error">
                <?= htmlspecialchars($error) ?>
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
                   value="<?= htmlspecialchars($activity["title"]) ?>"
                   required>

            <label for="description">Description</label>

            <textarea id="description"
                      name="description"
                      rows="4"><?= htmlspecialchars($activity["description"] ?? "") ?></textarea>

            <div class="time-grid">

                <div>
                    <label for="start_time">Start Time</label>

                    <input type="time"
                           id="start_time"
                           name="start_time"
                           value="<?= htmlspecialchars(substr($activity["start_time"] ?? "", 0, 5)) ?>"
                           required>
                </div>

                <div>
                    <label for="end_time">End Time</label>

                    <input type="time"
                           id="end_time"
                           name="end_time"
                           value="<?= htmlspecialchars(substr($activity["end_time"] ?? "", 0, 5)) ?>"
                           required>
                </div>

            </div>

            <label for="activity_order">Activity Order</label>

            <input type="number"
                   id="activity_order"
                   name="activity_order"
                   min="1"
                   value="<?= htmlspecialchars((string)$activity["activity_order"]) ?>"
                   required>

            <button type="submit" class="btn">
                Save Changes
            </button>

        </form>

    </div>

</main>

</body>
</html>
