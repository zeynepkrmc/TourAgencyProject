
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

// Approve or cancel a booking
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $bookingId = filter_var(
        $_POST["booking_id"] ?? null,
        FILTER_VALIDATE_INT
    );

    $action = $_POST["action"] ?? "";

    if (
        !$bookingId ||
        !in_array($action, ["confirmed", "cancelled"], true)
    ) {
        $error = "Invalid request.";
    } else {
        $stmt = $pdo->prepare(
            "UPDATE bookings
             SET status = ?
             WHERE id = ?
               AND status = 'pending'"
        );

        $stmt->execute([$action, $bookingId]);

        header("Location: reservations.php");
        exit;
    }
}

// Get booking requests
$sql = "SELECT
            b.id,
            b.number_of_travelers,
            b.total_price,
            b.currency,
            b.status,
            b.created_at,
            u.first_name,
            u.last_name,
            u.email,
            t.title AS tour_title
        FROM bookings b
        JOIN users u ON b.user_id = u.id
        JOIN trip_templates t ON b.template_id = t.id
        ORDER BY b.created_at DESC, b.id DESC";

$stmt = $pdo->query($sql);
$bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Reservations</title>

    <style>
        <style>
    * {
        box-sizing: border-box;
    }

    body {
        font-family: Arial, sans-serif;
        background: #f4f6f9;
        margin: 0;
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
        max-width: 1300px;
        margin: 40px auto;
        padding: 0 20px;
    }

    h1 {
        color: #243b55;
        margin-bottom: 25px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        background: white;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    }

    th, td {
        padding: 15px;
        border-bottom: 1px solid #e2e8f0;
        text-align: left;
        font-size: 14px;
    }

    th {
        background: #243b55;
        color: white;
        font-size: 15px;
    }

    tr:hover td {
        background: #f8fafc;
    }

    button {
        padding: 9px 14px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        font-size: 14px;
    }

    .approve {
        background: #238b45;
        color: white;
    }

    .approve:hover {
        background: #1b7137;
    }

    .cancel {
        background: #c0392b;
        color: white;
    }

    .cancel:hover {
        background: #a93226;
    }

    .error {
        color: red;
    }

    .actions form {
        display: inline-block;
        margin: 2px;
    }

    .status-badge {
        display: inline-block;
        padding: 7px 12px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: bold;
        white-space: nowrap;
    }

    .status-badge.confirmed {
        background: #d4edda;
        color: #155724;
    }

    .status-badge.cancelled {
        background: #f8d7da;
        color: #842029;
    }

    .status-badge.pending {
        background: #fff3cd;
        color: #856404;
    }

    .status-badge.completed {
        background: #dbeafe;
        color: #1e40af;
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
    }
</style>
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

    <h1>Reservation Requests</h1>

    <?php if ($error): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <?php if (empty($bookings)): ?>

        <p>No reservations yet.</p>

    <?php else: ?>

        <div style="overflow-x:auto;">
            <table>
                <tr>
                    <th>ID</th>
                    <th>Customer</th>
                    <th>Email</th>
                    <th>Tour</th>
                    <th>Travelers</th>
                    <th>Total Price</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>

                <?php foreach ($bookings as $booking): ?>
                    <tr>
                        <td><?= (int)$booking["id"] ?></td>

                        <td>
                            <?= htmlspecialchars(
                                $booking["first_name"] . " " .
                                $booking["last_name"]
                            ) ?>
                        </td>

                        <td><?= htmlspecialchars($booking["email"]) ?></td>

                        <td><?= htmlspecialchars($booking["tour_title"]) ?></td>

                        <td><?= (int)$booking["number_of_travelers"] ?></td>

                        <td>
                            <?= number_format((float)$booking["total_price"], 2) ?>
                            <?= htmlspecialchars($booking["currency"]) ?>
                        </td>

                        <td>
    <span class="status-badge <?= htmlspecialchars($booking["status"]) ?>">
        <?= htmlspecialchars(ucfirst($booking["status"])) ?>
    </span>
</td>

                        <td class="actions">
                            <?php if ($booking["status"] === "pending"): ?>

                                <form method="POST">
                                    <input type="hidden"
                                           name="booking_id"
                                           value="<?= (int)$booking["id"] ?>">
                                    <button class="approve"
                                            name="action"
                                            value="confirmed">
                                        Approve
                                    </button>
                                </form>

                                <form method="POST">
                                    <input type="hidden"
                                           name="booking_id"
                                           value="<?= (int)$booking["id"] ?>">
                                    <button class="cancel"
                                            name="action"
                                            value="cancelled">
                                        Cancel
                                    </button>
                                </form>

                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>

            </table>
        </div>

    <?php endif; ?>

</div>
</body>
</html>
