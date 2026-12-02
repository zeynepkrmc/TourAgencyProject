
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

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: manage_tours.php");
    exit;
}

// Verify CSRF token
if (
    empty($_SESSION["csrf_token"]) ||
    !hash_equals(
        $_SESSION["csrf_token"],
        $_POST["csrf_token"] ?? ""
    )
) {
    http_response_code(403);
    exit("Invalid request.");
}

$tourId = filter_var(
    $_POST["tour_id"] ?? null,
    FILTER_VALIDATE_INT
);

if (!$tourId || $tourId < 1) {
    exit("Invalid tour ID.");
}

try {
    $pdo->beginTransaction();

    $stmt = $pdo->prepare(
        "SELECT id FROM trip_templates WHERE id = ? FOR UPDATE"
    );
    $stmt->execute([$tourId]);

    if (!$stmt->fetch()) {
        $pdo->rollBack();
        header("Location: manage_tours.php?message=not_found");
        exit;
    }

    $stmt = $pdo->prepare(
        "SELECT COUNT(*) FROM bookings WHERE template_id = ?"
    );
    $stmt->execute([$tourId]);
    $bookingCount = (int)$stmt->fetchColumn();

    if ($bookingCount > 0) {
        $pdo->rollBack();
        header("Location: manage_tours.php?message=has_bookings");
        exit;
    }

    $stmt = $pdo->prepare(
        "DELETE FROM trip_templates WHERE id = ?"
    );
    $stmt->execute([$tourId]);

    $pdo->commit();

    header("Location: manage_tours.php?message=deleted");
    exit;

} catch (PDOException $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    header("Location: manage_tours.php?message=delete_failed");
    exit;
}
