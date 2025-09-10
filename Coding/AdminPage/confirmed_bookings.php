<?php
session_start();
include '../LoginPage/connect.php'; // Update with the correct path to your database connection file

// Ensure the admin is logged in
if (!isset($_SESSION['admin_id'])) {
    echo "Please log in as an admin.";
    exit;
}

// Retrieve all confirmed bookings details from the book_user table
$confirmed_query = "
    SELECT 
        book_user.flight_number, 
        book_user.class_type, 
        book_user.selected_seats, 
        GROUP_CONCAT(book_user.full_name SEPARATOR ', ') AS full_names, 
        users.email, 
        flights.departure_time, 
        SUM(DISTINCT book_user.total_price) AS total_price
    FROM book_user 
    JOIN users ON book_user.user_id = users.id
    JOIN flights ON book_user.flight_number = flights.flight_number
    WHERE book_user.status = 'confirmed'
    GROUP BY book_user.flight_number, book_user.class_type, book_user.selected_seats, users.email, flights.departure_time
    ORDER BY book_user.flight_number, book_user.class_type, book_user.selected_seats
";
$confirmed_result = mysqli_query($conn, $confirmed_query);

if ($confirmed_result && mysqli_num_rows($confirmed_result) > 0) {
    $confirmed_bookings = mysqli_fetch_all($confirmed_result, MYSQLI_ASSOC);
} else {
    $confirmed_bookings = [];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmed Bookings</title>
    <link rel="stylesheet" href="Admin.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f2f5;
            color: #333;
        }
        .ticket {
            border-bottom: 1px solid #ddd;
            padding: 15px 0;
            margin-bottom: 20px;
        }
        .ticket:last-child {
            border-bottom: none;
        }
        .ticket h2 {
            margin: 0 0 10px;
            color: #007bff;
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>Confirmed Bookings</h2>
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
                <a href="../MainPage/logout.php">
                    <button class="logout-button">Logout</button>
                </a>
            </div>
        </div>
        <div class="content2">
            <div class="header">
                <h1>All Confirmed Bookings</h1>
            </div>
            <?php if (!empty($confirmed_bookings)): ?>
                <?php foreach ($confirmed_bookings as $booking): ?>
                    <div class="ticket">
                        <h2>User Email: <?php echo htmlspecialchars($booking['email']); ?></h2>
                        <p><strong>Full Names:</strong> <?php echo htmlspecialchars($booking['full_names']); ?></p>
                        <p><strong>Flight Number:</strong> <?php echo htmlspecialchars($booking['flight_number']); ?></p>
                        <p><strong>Class Type:</strong> <?php echo htmlspecialchars($booking['class_type']); ?></p>
                        <p><strong>Selected Seats:</strong> <?php echo htmlspecialchars($booking['selected_seats']); ?></p>
                        <p><strong>Departure Time:</strong> <?php echo htmlspecialchars($booking['departure_time']); ?></p>
                        <p><strong>Total Price:</strong> NPR <?php echo number_format($booking['total_price'], 2); ?></p>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No confirmed bookings found.</p>
            <?php endif; ?>
        </div>
    </div>
    <?php mysqli_close($conn); ?>
</body>
</html>
