<?php
session_start();
include '../LoginPage/connect.php'; // Update with the correct path to your database connection file

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    echo "Please log in as an admin.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Flight Booking</title>
    <link rel="stylesheet" href="Admin.css"> <!-- Link to your CSS file -->
</head>
<body>
    <div class="sidebar">
        <h2>Admin Dashboard</h2>
        <ul>
            <li><a href="../AdminPage/AdminPage.php">Dashboard</a></li>
            <li><a href="../AdminPage/admin_bookings.php">Pending Bookings</a></li>
            <li><a href="../AdminPage/confirmed_bookings.php">Confirmed Bookings</a></li>
            <li><a href="../AdminPage/AddTicket.php">Add Flight</a></li>
            <li><a href="../AdminPage/update_ticket.php">Update Flight</a></li>
            <li><a href="../AdminPage/user_data.php">Users</a></li>
            <li><a href="../AdminPage/admin_view.php">View Admins</a></li>
            
        </ul>
    </div>

    <div class="content">
        <div class="header">
            <h1>Welcome, Admin</h1>
            <div class="user-info">
                <p>Admin</p>
                <a href="../MainPage/logout.php"><button class="logout-button">Logout</button></a>
            </div>
        </div>

        <div class="cards">
            <div class="card">
                <h3>Total Bookings</h3>
                <p>
                    <?php
                    $result = $conn->query("
                        SELECT COUNT(DISTINCT flight_number, selected_seats, user_id) AS total 
                        FROM book_user
                    ");
                    $total_bookings = $result->fetch_assoc();
                    echo $total_bookings['total'];
                    ?>
                </p>
            </div>
            <div class="card">
                <h3>Available Flights</h3>
                <p>
                    <?php
                    $result = $conn->query("SELECT COUNT(*) AS total FROM flights");
                    $available_flights = $result->fetch_assoc();
                    echo $available_flights['total'];
                    ?>
                </p>
            </div>
            <div class="card">
                <h3>Registered Users</h3>
                <p>
                    <?php
                    $result = $conn->query("SELECT COUNT(*) AS total FROM users");
                    $total_users = $result->fetch_assoc();
                    echo $total_users['total'];
                    ?>
                </p>
            </div>
            <div class="card">
                <h3>Total Revenue</h3>
                <p>
                    <?php
                    $result = $conn->query("
                        SELECT SUM(total_price) AS total_revenue 
                        FROM (
                            SELECT DISTINCT flight_number, selected_seats, total_price 
                            FROM book_user 
                            WHERE status = 'confirmed'
                        ) AS unique_bookings
                    ");
                    $revenue = $result->fetch_assoc();
                    echo "NPR " . number_format($revenue['total_revenue'], 2);
                    ?>
                </p>
            </div>
            <div class="card">
                <h3>Pending Revenue</h3>
                <p>
                    <?php
                    $result = $conn->query("
                        SELECT SUM(total_price) AS pending_revenue 
                        FROM (
                            SELECT DISTINCT flight_number, selected_seats, total_price 
                            FROM book_user 
                            WHERE status != 'confirmed' AND status != 'canceled'
                        ) AS unique_pending_bookings
                    ");
                    $pending_revenue = $result->fetch_assoc();
                    echo "NPR " . number_format($pending_revenue['pending_revenue'], 2);
                    ?>
                </p>
            </div>

        </div>

        <div class="main-section">
            <h2>Recent Bookings</h2>
            <table>
                <thead>
                    <tr>
                        <th>User Name</th>
                        <th>User Email </th>
                        <th>Phone Number</th>
                        <th>Email</th>
                        <th>Flight Number</th>
                        <th>Class Type</th>
                        <th>Selected Seats</th>
                        <th>Status</th>
                        <th>Total Price</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "
                        SELECT DISTINCT CONCAT(users.fname, ' ', users.lname) AS user_name, 
                                        users.email AS user_email, 
                                        book_user.email AS email, 
                                        book_user.phone_number,
                                        book_user.flight_number, 
                                        book_user.class_type, 
                                        book_user.selected_seats, 
                                        book_user.status, 
                                        book_user.total_price
                        FROM book_user 
                        JOIN users ON book_user.user_id = users.id
                        ORDER BY book_user.id DESC LIMIT 10
                    ";
                    $result = $conn->query($sql);

                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td>". htmlspecialchars($row['user_name']) ."</td>";
                            echo "<td>". htmlspecialchars($row['user_email']) ."</td>"; // user_email from users table
                            echo "<td>". htmlspecialchars($row['phone_number']) ."</td>";
                            echo "<td>". htmlspecialchars($row['email']) ."</td>"; // email from book_user table
                            echo "<td>". htmlspecialchars($row['flight_number']) ."</td>";
                            echo "<td>". htmlspecialchars($row['class_type']) ."</td>";
                            echo "<td>". htmlspecialchars($row['selected_seats']) ."</td>";
                            echo "<td>". htmlspecialchars($row['status']) ."</td>";
                            echo "<td>NPR " . number_format($row['total_price'], 2) . "</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='9'>No recent bookings found</td></tr>";
                    }

                    $conn->close();
                    ?>
                </tbody>
            </table>
        </div>

    </div>
</body>
</html>
