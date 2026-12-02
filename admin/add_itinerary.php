
<?php
session_start();

if (
    !isset($_SESSION["user_id"]) ||
    ($_SESSION["role"] ?? "") !== "admin"
) {
    header("Location: ../auth/login.php");
    exit;
}

require_once "../config/database.php";

$tourId = filter_input(INPUT_GET, "tour_id", FILTER_VALIDATE_INT);

if (!$tourId || $tourId < 1) {
    exit("Invalid tour ID.");
}

// Get tour information
$stmt = $pdo->prepare(
    "SELECT id, title, duration_days
     FROM trip_templates
     WHERE id = ?"
);
$stmt->execute([$tourId]);
$tour = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$tour) {
    exit("Tour not found.");
}

$error = "";
$success = "";

// Save itinerary day
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $dayNumber = filter_var(
        $_POST["day_number"] ?? null,
        FILTER_VALIDATE_INT
    );

    $title = trim($_POST["title"] ?? "");
    $description = trim($_POST["description"] ?? "");

    if (
        $dayNumber === false ||
        $dayNumber < 1 ||
        $dayNumber > (int)$tour["duration_days"] ||
        $title === ""
    ) {
        $error = "Please enter valid day information.";
    } else {

        try {
            $sql = "INSERT INTO template_days
                    (template_id, day_number, title, description)
                    VALUES (?, ?, ?, ?)";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                $tourId,
                $dayNumber,
                $title,
                $description
            ]);

            $success = "Itinerary day added successfully!";

        } catch (PDOException $e) {
            $error = "This day may already exist.";
        }
    }
}

// Get existing days
//$stmt = $pdo->prepare(
 //   "SELECT day_number, title, description
   //  FROM template_days
     //WHERE template_id = ?
     //ORDER BY day_number"
//);
//$stmt->execute([$tourId]);
//$days = $stmt->fetchAll(PDO::FETCH_ASSOC);
// Get existing days and activity counts
// Every days ID is fethed. Left join brings if the days does not have activity.
// COUNT(a.id) : counting how many activities in one day.
// GROUP BY : Grouping tha activities according to related days.
$stmt = $pdo->prepare(
    "SELECT
        d.id, 
        d.day_number,
        d.title,
        d.description,
        COUNT(a.id) AS activity_count
     FROM template_days d
     LEFT JOIN template_activities a
        ON d.id = a.template_day_id
     WHERE d.template_id = ?
     GROUP BY d.id, d.day_number, d.title, d.description
     ORDER BY d.day_number"
);

$stmt->execute([$tourId]);
$days = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Itinerary</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            color: #333;
        }

        .container {
            max-width: 800px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }

        input, textarea {
            width: 100%;
            padding: 10px;
            margin-top: 7px;
            box-sizing: border-box;
        }

        button {
            margin-top: 20px;
            padding: 12px 20px;
            background: #243b55;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .success { color: green; }
        .error { color: red; }

        header {
    background: #243b55;
    color: white;
    padding: 20px 40px;
}

.day-card {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    padding: 20px;
    margin-bottom: 15px;
}

.day-card h3 {
    margin-top: 0;
    color: #243b55;
}

.activity-count {
    color: #1769aa;
    font-size: 14px;
    font-weight: bold;
}

.btn {
    display: inline-block;
    padding: 10px 15px;
    background: #243b55;
    color: white;
    text-decoration: none;
    border-radius: 5px;
}

.btn:hover {
    background: #385b80;
}

.back-btn {
    display: inline-block;
    padding: 10px 18px;
    margin-bottom: 15px;
    background: white;
    color: #243b55;
    border: 1px solid #243b55;
    border-radius: 6px;
    text-decoration: none;
}

.back-btn:hover {
    background: #243b55;
    color: white;
}

    </style>
</head>
<body>
<header>
    <h2>Travel Agency | Manage Itinerary</h2>
</header>
<main class="container">

    <a href="manage_tours.php" class="back-btn">
    &larr; Back to Tours
</a>

    <h1>
        Daily Itinerary:
        <?= htmlspecialchars($tour["title"]) ?>
    </h1>

    <div class="card">

        <h2>Add Day</h2>

        <?php if ($error): ?>
            <p class="error"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <?php if ($success): ?>
            <p class="success"><?= htmlspecialchars($success) ?></p>
        <?php endif; ?>

        <form method="POST">

            <label>Day Number</label>
            <input
                type="number"
                name="day_number"
                min="1"
                max="<?= (int)$tour["duration_days"] ?>"
                required>

            <label>Day Title</label>
            <input type="text" name="title" required>

            <label>Description</label>
            <textarea name="description" rows="4"></textarea>

            <button type="submit">Add Day</button>

        </form>

    </div>

<div class="card">

    <h2>Existing Days</h2>

    <?php if (empty($days)): ?>

        <p>No itinerary days added yet.</p>

    <?php else: ?>

        <?php foreach ($days as $day): ?>

            <div class="day-card">

                <h3>
                    Day <?= (int)$day["day_number"] ?>:
                    <?= htmlspecialchars($day["title"]) ?>
                </h3>

                <p>
                    <?= htmlspecialchars($day["description"] ?? "") ?>
                </p>

                <p class="activity-count">
                    <?= (int)$day["activity_count"] ?>
                    planned activities
                </p>
                <!-- Through this link, whichever day's button the admin clicks, they will manage only the activities for that specific day. */-->
                <a class="btn"
                   href="manage_activities.php?day_id=<?= (int)$day["id"] ?>">
                    Manage Activities
                </a>

            </div>

        <?php endforeach; ?>

    <?php endif; ?>

</div>

    

</main>
</body>
</html>
