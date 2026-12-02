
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

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $title = trim($_POST["title"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $duration = filter_var(
        $_POST["duration_days"] ?? null,
        FILTER_VALIDATE_INT
    );
    $price = $_POST["price_per_person"] ?? "";
    $image = trim($_POST["cover_image"] ?? "");
    $status = $_POST["status"] ?? "draft";

    if (
        $title === "" ||
        $duration === false ||
        $duration < 1 ||
        !is_numeric($price) ||
        (float)$price < 0 ||
        !in_array($status, ["draft", "published"], true)
    ) {
        $error = "Please enter valid tour information.";
    } else {

        $sql = "INSERT INTO trip_templates
                (created_by, title, description,
                 duration_days, price_per_person,
                 currency, cover_image, status)
                VALUES (?, ?, ?, ?, ?, 'EUR', ?, ?)";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            $_SESSION["user_id"],
            $title,
            $description,
            $duration,
            $price,
            $image,
            $status
        ]);

        //header("Location: manage_tours.php");
        header("Location: dashboard.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Tour</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
        }

        .container {
            max-width: 600px;
            margin: 50px auto;
            background: white;
            padding: 30px;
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

        a {
            color: #243b55;
        }

        .error {
            color: red;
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

header a {
    color: white;
    text-decoration: none;
    font-size: 16px;
}

header a:hover {
    text-decoration: underline;
}
    </style>
</head>
<body>
<header>
    <h2>Travel Agency | Admin</h2>

    <nav>
        <a href="dashboard.php">
            &larr; Back to Dashboard
        </a>
    </nav>
</header>

<div class="container">

    

    <h1>Add New Tour</h1>

    <?php if ($error): ?>
        <p class="error">
            <?= htmlspecialchars($error) ?>
        </p>
    <?php endif; ?>

    <form method="POST">

        <label>Tour Name</label>
        <input type="text" name="title" required>

        <label>Description</label>
        <textarea name="description" rows="4"></textarea>

        <label>Duration (Days)</label>
        <input type="number" name="duration_days"
               min="1" required>

        <label>Price per Person (EUR)</label>
        <input type="number" name="price_per_person"
               min="0" step="0.01" required>

        <label>Image URL</label>
        <input type="url" name="cover_image">

        <label>Status</label>
        <select name="status">
            <option value="draft">Draft</option>
            <option value="published">Published</option>
        </select>

        <button type="submit">Save Tour</button>

    </form>

</div>

</body>
</html>
