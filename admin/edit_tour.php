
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

$tourId = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$tourId || $tourId < 1) {
    exit("Invalid tour ID.");
}

$stmt = $pdo->prepare(
    "SELECT * FROM trip_templates WHERE id = ?"
);
$stmt->execute([$tourId]);
$tour = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$tour) {
    exit("Tour not found.");
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $title = trim($_POST["title"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $duration = filter_var(
        $_POST["duration_days"] ?? null,
        FILTER_VALIDATE_INT
    );
    $priceInput = trim($_POST["price_per_person"] ?? "");
    $status = $_POST["status"] ?? "";

    if (
        $title === "" ||
        $duration === false ||
        $duration < 1 ||
        $duration > 365 ||
        !is_numeric($priceInput) ||
        (float)$priceInput < 0 ||
        !in_array($status, ["draft", "published"], true)
    ) {
        $error = "Please enter valid tour information.";
    } else {

        // Prevent reducing duration below existing itinerary days
        $check = $pdo->prepare(
            "SELECT COALESCE(MAX(day_number), 0)
             FROM template_days
             WHERE template_id = ?"
        );
        $check->execute([$tourId]);
        $maxDay = (int)$check->fetchColumn();

        if ($duration < $maxDay) {
            $error = "This tour already has itinerary days beyond the selected duration.";
        } else {

            $stmt = $pdo->prepare(
                "UPDATE trip_templates
                 SET title = ?,
                     description = ?,
                     duration_days = ?,
                     price_per_person = ?,
                     status = ?
                 WHERE id = ?"
            );

            $stmt->execute([
                $title,
                $description,
                $duration,
                $priceInput,
                $status,
                $tourId
            ]);

            header("Location: manage_tours.php");
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Tour</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            color: #333;
        }
        .container {
            max-width: 700px;
            margin: 40px auto;
            padding: 0 20px;
        }
        .card {
            background: white;
            padding: 25px;
            border-radius: 10px;
        }
        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }
        input, textarea, select {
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
        .error { color: red; }
    </style>
</head>
<body>
<main class="container">

    <a href="manage_tours.php">Back to Manage Tours</a>
    <h1>Edit Tour</h1>

    <div class="card">

        <?php if ($error): ?>
            <p class="error"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <form method="POST">

            <label>Tour Title</label>
            <input type="text" name="title" required
                   value="<?= htmlspecialchars($tour["title"]) ?>">

            <label>Description</label>
            <textarea name="description" rows="5"><?= htmlspecialchars($tour["description"] ?? "") ?></textarea>

            <label>Duration (Days)</label>
            <input type="number" name="duration_days"
                   min="1" max="365" required
                   value="<?= (int)$tour["duration_days"] ?>">

            <label>Price per Person (EUR)</label>
            <input type="number" name="price_per_person"
                   min="0" step="0.01" required
                   value="<?= htmlspecialchars((string)$tour["price_per_person"]) ?>">

            <label>Status</label>
            <select name="status">
                <option value="draft"
                    <?= $tour["status"] === "draft" ? "selected" : "" ?>>
                    Draft
                </option>
                <option value="published"
                    <?= $tour["status"] === "published" ? "selected" : "" ?>>
                    Published
                </option>
            </select>

            <button type="submit">Save Changes</button>

        </form>

    </div>
</main>
</body>
</html>
