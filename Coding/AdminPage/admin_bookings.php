<?php
session_start();
include '../LoginPage/connect.php'; // Update with the correct path to your database connection file

// Ensure the admin is logged in
if (!isset($_SESSION['admin_id'])) {
    echo "Please log in as an admin.";
    exit;
}

// Check if the form was submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['user_id'], $_POST['flight_number'], $_POST['class_type'], $_POST['selected_seats'], $_POST['action'])) {
        // Handle user_id as an array
        $user_ids = is_array($_POST['user_id']) ? implode(',', array_map('intval', $_POST['user_id'])) : intval($_POST['user_id']);
        $flight_number = mysqli_real_escape_string($conn, $_POST['flight_number']);
        $class_type = mysqli_real_escape_string($conn, $_POST['class_type']);
        $selected_seats = mysqli_real_escape_string($conn, $_POST['selected_seats']);
        $action = $_POST['action'];

        // Determine the status based on the action
        $status = ($action == 'confirm') ? 'confirmed' : 'canceled';

        // Update the booking status
        $update_query = "
            UPDATE book_user 
            SET status = '$status' 
            WHERE user_id IN ($user_ids) 
              AND flight_number = '$flight_number' 
              AND class_type = '$class_type' 
              AND selected_seats = '$selected_seats'
        ";

        if (mysqli_query($conn, $update_query)) {
            if ($status == 'canceled') {
                // Update seat availability
                $seats = explode(',', $selected_seats);
                foreach ($seats as $seat) {
                    $seat = mysqli_real_escape_string($conn, trim($seat));
                    $update_seat_query = "
                        UPDATE seats 
                        SET is_available = 1 
                        WHERE flight_number = '$flight_number' 
                          AND seat_number = '$seat' 
                          AND class_type = '$class_type'
                    ";
                    mysqli_query($conn, $update_seat_query);
                }
            }
            $message = ($status == 'confirmed') ? 'Booking confirmed successfully!' : 'Booking canceled successfully!';
            echo "<script>
                alert('$message');
                window.location.href = '../AdminPage/admin_bookings.php'; // Redirect to bookings page
            </script>";
        } else {
            echo "<script>alert('Error updating booking: " . mysqli_error($conn) . "');</script>";
        }
    } else {
        echo "<script>alert('Required data is missing.');</script>";
    }
}

// Retrieve all pending bookings details from the book_user table
$booking_query = "
    SELECT 
        book_user.flight_number, 
        book_user.class_type, 
        book_user.selected_seats, 
        GROUP_CONCAT(book_user.full_name SEPARATOR ', ') AS full_names, 
        users.email, 
        book_user.total_price,
        book_user.status,
        GROUP_CONCAT(book_user.user_id) AS user_ids,
        flights.departure_time
    FROM book_user
    JOIN users ON book_user.user_id = users.id
    JOIN flights ON book_user.flight_number = flights.flight_number
    WHERE book_user.status = 'pending'
    GROUP BY book_user.flight_number, book_user.class_type, book_user.selected_seats, users.email, book_user.status, flights.departure_time
    ORDER BY book_user.flight_number, book_user.class_type, book_user.selected_seats
";

$booking_result = mysqli_query($conn, $booking_query);

if ($booking_result && mysqli_num_rows($booking_result) > 0) {
    $bookings = mysqli_fetch_all($booking_result, MYSQLI_ASSOC);
} else {
    $bookings = [];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Bookings</title>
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
        .button {
            background-color: #007bff;
            color: white;
            border: none;
            padding: 10px 15px;
            cursor: pointer;
            border-radius: 5px;
            margin-right: 5px;
        }
        .button.cancel {
            background-color: #ff4d4d;
        }
        .button.cancel:hover {
            background-color: #e60000;
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>User Bookings</h2>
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
                <h1>All User Bookings</h1>
            </div>
            <?php if (!empty($bookings)): ?>
                <?php foreach ($bookings as $booking): ?>
                    <div class="ticket">
                        <h2>User Email: <?php echo htmlspecialchars($booking['email']); ?></h2>
                        <p><strong>Full Names:</strong> <?php echo htmlspecialchars($booking['full_names']); ?></p>
                        <p><strong>Flight Number:</strong> <?php echo htmlspecialchars($booking['flight_number']); ?></p>
                        <p><strong>Class Type:</strong> <?php echo htmlspecialchars($booking['class_type']); ?></p>
                        <p><strong>Selected Seats:</strong> <?php echo htmlspecialchars($booking['selected_seats']); ?></p>
                        <p><strong>Departure Time:</strong> <?php echo htmlspecialchars($booking['departure_time']); ?></p>
                        <p><strong>Total Price:</strong> NPR <?php echo number_format($booking['total_price'], 2); ?></p>
                        <p><strong>Status:</strong> <?php echo htmlspecialchars($booking['status']); ?></p>
                        <form method="POST" action="">
                            <?php 
                            $user_ids = explode(',', $booking['user_ids']);
                            foreach ($user_ids as $user_id) {
                                echo '<input type="hidden" name="user_id[]" value="' . htmlspecialchars($user_id) . '">';
                            }
                            ?>
                            <input type="hidden" name="flight_number" value="<?php echo htmlspecialchars($booking['flight_number']); ?>">
                            <input type="hidden" name="class_type" value="<?php echo htmlspecialchars($booking['class_type']); ?>">
                            <input type="hidden" name="selected_seats" value="<?php echo htmlspecialchars($booking['selected_seats']); ?>">
                            <button type="submit" name="action" value="confirm" class="button">Confirm Booking</button>
                            <button type="submit" name="action" value="cancel" class="button cancel">Cancel Booking</button>
                        </form>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No bookings found.</p>
            <?php endif; ?>
        </div>
    </div>
    <?php mysqli_close($conn); ?>
</body>
</html>
