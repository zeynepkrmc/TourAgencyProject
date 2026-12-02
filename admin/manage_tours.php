
<?php
// This page will list all tours and display a separate
//  "Manage Itinerary" link for each tour.
session_start();

if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

if (
    !isset($_SESSION["user_id"]) ||
    ($_SESSION["role"] ?? "") !== "admin"
) {
    header("Location: ../auth/login.php");
    exit;
}

require_once "../config/database.php";

// Get all tours with their creator's name
$sql = "SELECT
            t.id,
            t.title,
            t.duration_days,
            t.price_per_person,
            t.currency,
            t.status,
            u.id AS admin_id,
            CONCAT(u.first_name, ' ', u.last_name) AS admin_name
        FROM trip_templates t
        JOIN users u ON t.created_by = u.id
        ORDER BY t.id DESC";

$stmt = $pdo->query($sql);
$tours = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Tours</title>
<style>
    * {
        box-sizing: border-box;
    }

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

    header a {
        color: white;
        text-decoration: none;
        font-size: 16px;
    }

    header a:hover {
        text-decoration: underline;
    }

    .container {
        max-width: 1100px;
        margin: 40px auto;
        padding: 0 20px;
    }

    .page-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
        gap: 15px;
        flex-wrap: wrap;
    }

    .page-heading h1 {
        margin: 0;
        color: #243b55;
    }

    .tour-card {
        background: white;
        padding: 25px;
        margin-bottom: 20px;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    }

    .tour-card h2 {
        margin-top: 0;
        color: #243b55;
    }

    .tour-card p {
        line-height: 1.6;
        margin: 12px 0;
    }

    .btn {
        display: inline-block;
        padding: 11px 18px;
        background: #243b55;
        color: white;
        text-decoration: none;
        border-radius: 6px;
        margin: 5px 5px 5px 0;
        font-size: 15px;
        transition: 0.2s;
    }

    .btn:hover {
        background: #385b80;
    }

    .status {
        text-transform: capitalize;
        font-weight: bold;
    }

    .tour-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
    }

    .tour-header h2 {
        margin: 0;
    }

    .status-badge {
        display: inline-block;
        padding: 8px 14px;
        border-radius: 20px;
        font-size: 14px;
        font-weight: bold;
        white-space: nowrap;
    }

    .status-badge.published {
        background-color: #d4edda;
        color: #155724;
    }

    .status-badge.draft {
        background-color: #fff3cd;
        color: #856404;
    }

    .delete-btn {
        background: #c0392b;
        color: white;
        padding: 11px 18px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-family: inherit;
        font-size: 15px;
        transition: 0.2s;
    }

    .delete-btn:hover {
        background: #a93226;
    }

    @media (max-width: 600px) {
        header {
            padding: 20px;
        }

        header h2 {
            font-size: 20px;
        }

        .container {
            margin: 25px auto;
        }

        .tour-card {
            padding: 20px;
        }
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

<main class="container">

    <div class="page-heading">
    <h1>Manage Tours</h1>

    <a class="btn" href="add_tour.php">
        Add New Tour
    </a>
</div>

    <!-- To display the result to the user after the deletion operation -->
<?php
$messages = [
    "deleted" => "Tour deleted successfully.",
    "has_bookings" => "This tour has reservations. Change its status to Draft instead.",
    "not_found" => "Tour not found.",
    "delete_failed" => "Tour could not be deleted because of related records."
];

$messageKey = $_GET["message"] ?? "";

if (isset($messages[$messageKey])) {
    echo "<p>" . htmlspecialchars($messages[$messageKey]) . "</p>";
}
?>


    <!-- <a class="btn" href="add_tour.php">Add New Tour</a> -->

    <?php if (empty($tours)): ?>

        <p>No tours available.</p>

    <?php else: ?>

        <?php foreach ($tours as $tour): ?>

            <div class="tour-card">

                <div class="tour-header">
    <h2>
        <?= htmlspecialchars($tour["title"]) ?>
    </h2>

    <span class="status-badge <?= htmlspecialchars($tour["status"]) ?>">
        <?= htmlspecialchars(ucfirst($tour["status"])) ?>
    </span>
</div>

                <p>
                    <strong>Duration:</strong>
                    <?= (int)$tour["duration_days"] ?> Days
                </p>

                <p>
                    <strong>Price:</strong>
                    <?= number_format(
                        (float)$tour["price_per_person"], 2
                    ) ?>
                    <?= htmlspecialchars($tour["currency"]) ?>
                </p>

                <p>
                    <strong>Created By:</strong>
                    <?= htmlspecialchars($tour["admin_name"]) ?>
                    (ID: <?= (int)$tour["admin_id"] ?>)
                </p>

                

                <a class="btn"
                   href="add_itinerary.php?tour_id=<?= (int)$tour["id"] ?>">
                    Manage Itinerary
                </a>

                
<a class="btn"
   href="edit_tour.php?id=<?= (int)$tour["id"] ?>">
    Edit Tour
</a>


<form action="delete_tour.php"
      method="POST"
      style="display:inline;"
      onsubmit="return confirm('Are you sure you want to delete this tour?');">

    <input type="hidden"
           name="tour_id"
           value="<?= (int)$tour["id"] ?>">

    <input type="hidden"
           name="csrf_token"
           value="<?= htmlspecialchars($_SESSION["csrf_token"]) ?>">

    <button type="submit" class="delete-btn">
    Delete Tour
</button>
</form>
<!-- Here tour control is made; if there are customers in the tour, tour does not deleted; -->
<!-- if the tour has no reservation tour is deleted.  -->

            </div>

        <?php endforeach; ?>

    <?php endif; ?>

</main>

</body>
</html>
