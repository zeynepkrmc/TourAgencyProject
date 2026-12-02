
<?php
session_start();

// Only admins can access this page
if (
    !isset($_SESSION["user_id"]) ||
    ($_SESSION["role"] ?? "") !== "admin"
) {
    header("Location: ../auth/login.php");
    exit;
}

$adminName = $_SESSION["first_name"] ?? "Admin";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Travel Agency</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            color: #333;
        }

        header {
            background: #243b55;
            color: white;
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header h2 {
            margin: 0;
        }

        header a {
            color: white;
            text-decoration: none;
        }

        main {
            max-width: 1000px;
            margin: 50px auto;
            padding: 0 20px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }

        .card h3 {
            margin-top: 0;
        }

        .card p {
            color: #666;
        }

        .card a {
            display: inline-block;
            margin-top: 10px;
            background: #243b55;
            color: white;
            padding: 10px 15px;
            border-radius: 5px;
            text-decoration: none;
        }

        .card a:hover {
            background: #385b80;
        }
    </style>
</head>

<body>

<header>
    <h2>Travel Agency | Admin</h2>
    <a href="../auth/logout.php">Logout</a>
</header>

<main>
    <h1>
        Welcome, <?= htmlspecialchars($adminName) ?>!
    </h1>

    <p>Manage your tour packages and reservations here.</p>

    <div class="cards">

        <div class="card">
            <h3>Manage Tours</h3>
            <p>Add, edit and delete tour packages.</p>
            <a href="manage_tours.php">Manage Tours</a>
        </div>

        <div class="card">
            <h3>Add New Tour</h3>
            <p>Create a new tour package.</p>
            <a href="add_tour.php">Add Tour</a>
        </div>

        <div class="card">
            <h3>Reservations</h3>
            <p>View and manage booking requests.</p>
            <a href="reservations.php">View Reservations</a>
        </div>

        <p>
   
</p>

    </div>
</main>

</body>
</html>
