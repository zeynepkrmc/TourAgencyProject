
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

// Allow only POST requests
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    exit("Method not allowed.");
}

// Validate CSRF token
if (
    empty($_SESSION["activity_csrf_token"]) ||
    !hash_equals(
        $_SESSION["activity_csrf_token"],
        $_POST["csrf_token"] ?? ""
    )
) {
    http_response_code(403);
    exit("Invalid request.");
}

// Get activity ID
$activityId = filter_input(
    INPUT_POST,
    "activity_id",
    FILTER_VALIDATE_INT
);

if (!$activityId || $activityId < 1) {
    exit("Invalid activity ID.");
}

// Find the activity and its day
$stmt = $pdo->prepare(
    "SELECT template_day_id
     FROM template_activities
     WHERE id = ?"
);

$stmt->execute([$activityId]);
$activity = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$activity) {
    exit("Activity not found.");
}

$dayId = (int)$activity["template_day_id"];

// Delete activity
try {

    $stmt = $pdo->prepare(
        "DELETE FROM template_activities
         WHERE id = ?"
    );

    $stmt->execute([$activityId]);

    header(
        "Location: manage_activities.php?day_id="
        . $dayId . "&deleted=1"
    );
    exit;

} catch (PDOException $e) {

    header(
        "Location: manage_activities.php?day_id="
        . $dayId . "&delete_error=1"
    );
    exit;

}
