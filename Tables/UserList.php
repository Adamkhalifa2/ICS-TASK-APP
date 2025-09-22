<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/css/style.css">
    <title>ICS 2.2 - Registered Users</title>
</head>
<body>
<div class="container">
    <h1>ICS 2.2 - Registered Users List</h1>
    <p>Users who have signed up for the system, displayed in ascending order by registration date.</p>

    <?php
    // Direct database connection to avoid path issues
    // You can update these values to match your database
    $host = "localhost";
    $username = "root";
    $password = "";
    $database = "ics_task_app"; // Change this to your actual database name
    $port = 3306;

    $connection = new mysqli($host, $username, $password, $database, $port);

    if ($connection->connect_error) {
        die("Connection failed: " . $connection->connect_error);
    }

    // Modified query to order by registration date in ascending order (assignment requirement)
    $sqldata = "SELECT * FROM users ORDER BY registration_date ASC";
    $dbresult = mysqli_query($connection, $sqldata);

    if ($dbresult && $dbresult->num_rows > 0) {
        echo "<table>";
        echo "<thead>";
        echo "<tr>";
        echo "<th>#</th>";  // Added numbering column for assignment requirement
        echo "<th>First Name</th>";
        echo "<th>Last Name</th>";
        echo "<th>Email</th>";
        echo "<th>Registration Date</th>";
        echo "</tr>";
        echo "</thead>";
        echo "<tbody>";

        // Initialize counter for numbering - Assignment Requirement
        $counter = 1;

        while($row = $dbresult->fetch_assoc()) {
            echo "<tr>";
            echo "<td><strong>" . $counter . "</strong></td>";  // Numbered list requirement
            echo "<td>" . htmlspecialchars($row["firstname"]) . "</td>";
            echo "<td>" . htmlspecialchars($row["lastname"]) . "</td>";
            echo "<td>" . htmlspecialchars($row["email"]) . "</td>";
            echo "<td>" . date('Y-m-d H:i:s', strtotime($row["registration_date"])) . "</td>";
            echo "</tr>";

            $counter++; // Increment counter for next user
        }

        echo "</tbody>";
        echo "</table>";

        // Display total count
        echo "<div class='user-count'>";
        echo "<p><strong>Total Registered Users: " . ($counter - 1) . "</strong></p>";
        echo "</div>";

    } else {
        echo "<div class='no-users'>";
        echo "<p>No users have registered yet.</p>";
        echo "</div>";
    }

    // Close database connection
    mysqli_close($connection);
    ?>

    <div class="navigation">
        <a href="../index.php" class="btn">Back to Home</a>
        <a href="../courses.php" class="btn">View Courses</a>
    </div>
</div>

<style>
    .container {
        max-width: 1000px;
        margin: 0 auto;
        padding: 20px;
        font-family: Arial, sans-serif;
    }

    h1 {
        color: #007cba;
        text-align: center;
        margin-bottom: 10px;
    }

    p {
        text-align: center;
        color: #666;
        margin-bottom: 30px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin: 20px 0;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }

    th, td {
        padding: 12px;
        text-align: left;
        border-bottom: 1px solid #ddd;
    }

    th {
        background-color: #007cba;
        color: white;
        font-weight: bold;
    }

    tr:nth-child(even) {
        background-color: #f8f9fa;
    }

    tr:hover {
        background-color: #e9ecef;
    }

    .user-count {
        text-align: center;
        margin: 20px 0;
        padding: 15px;
        background-color: #e8f4fd;
        border-radius: 5px;
    }

    .no-users {
        text-align: center;
        margin: 40px 0;
        padding: 30px;
        background-color: #f8f9fa;
        border-radius: 5px;
        color: #666;
    }

    .navigation {
        text-align: center;
        margin-top: 30px;
    }

    .btn {
        display: inline-block;
        padding: 10px 20px;
        margin: 0 10px;
        background-color: #007cba;
        color: white;
        text-decoration: none;
        border-radius: 5px;
        transition: background-color 0.3s;
    }

    .btn:hover {
        background-color: #005a8b;
    }
</style>
</body>
</html>
