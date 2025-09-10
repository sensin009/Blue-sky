<?php
session_start();
include '../LoginPage/connect.php';

$current_time = time();

// Ensure the user is logged in
if (isset($_SESSION['user_id'])) {
    $user_id = mysqli_real_escape_string($conn, $_SESSION['user_id']);

    // Retrieve booking details along with departure time from the book_user and flights tables
    $booking_query = "
        SELECT 
            b.flight_number, 
            b.class_type, 
            b.selected_seats, 
            b.email, 
            b.phone_number, 
            b.total_price, 
            f.departure_time,
            b.status,
            UNIX_TIMESTAMP(b.updated_at) AS updated_timestamp
        FROM 
            book_user b
        JOIN 
            flights f ON b.flight_number = f.flight_number 
        WHERE 
            b.user_id = '$user_id'
            AND (
                b.status != 'canceled' 
                OR (b.status = 'canceled' AND UNIX_TIMESTAMP(NOW()) - UNIX_TIMESTAMP(b.updated_at) < 3600)
            )
        GROUP BY 
            b.user_id,
            b.flight_number, 
            b.class_type, 
            b.selected_seats
        ORDER BY 
            f.departure_time DESC
    ";
    $booking_result = mysqli_query($conn, $booking_query);

    if ($booking_result && mysqli_num_rows($booking_result) > 0) {
        $bookings = mysqli_fetch_all($booking_result, MYSQLI_ASSOC);
    } else {
        $bookings = [];
    }
} else {
    echo "User not logged in.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Tickets</title>
    <!-- <link rel="stylesheet" href="../MainPage/home.css"> -->
    <style>
   body {
    font-family: 'Arial', sans-serif;
    background-color:#fff;
    color: #333;
    margin: 0;
    padding: 0;
}

.content {
    max-width: 900px;
    margin: 40px auto;
    padding: 20px;
    background-color: #ffffff;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
}

h1 {
    text-align: center;
    color: #6C3483;
    margin-bottom: 20px;
    font-size: 2rem;
}

.ticket {
    display: flex;
    flex-direction: column;
    padding: 20px;
    border: 1px solid #ddd;
    border-radius: 10px;
    background-color: #fdfdfd;
    margin-bottom: 20px;
    box-shadow: 0 2px 15px rgba(0, 0, 0, 0.05);
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.ticket:hover {
    transform: translateY(-5px);
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
}

.ticket-content h2 {
    margin: 0 0 15px;
    color:  #5DADE2;
    font-size: 1.2rem;
    border-bottom: 1px solid #ddd;
    padding-bottom: 5px;
}

.ticket-content p {
    margin: 8px 0;
    font-size: 1rem;
    line-height: 1.4;
}

.passenger-list {
    list-style: none;
    padding: 0;
    margin-top: 10px;
}

.passenger-list li {
    background-color: #f7f9fc;
    padding: 8px 12px;
    margin: 6px 0;
    border-radius: 5px;
    font-size: 0.95rem;
}


.ticket-actions {
    margin-top: 15px;
    text-align: right;
}

.button {
    display: inline-block;
    padding: 10px 18px;
    background-color: #007bff;
    color: #ffffff;
    font-size: 0.95rem;
    text-align: center;
    text-decoration: none;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    transition: background-color 0.3s ease, box-shadow 0.2s ease;
    margin: 5px 0;
}

.button:hover {
    background-color: #0056b3;
    box-shadow: 0 3px 10px rgba(0, 0, 0, 0.15);
}

.button:hover {
    background-color: #0056b3;
    box-shadow: 0 3px 10px rgba(0, 0, 0, 0.15);
 }
 .download-button
  {
    background-color: #28a745;
 }

.cancel-button {
    background-color: #dc3545; /* Red color for Cancel button */
    color: #fff; /* White text */
    border: none; /* No border */
    padding: 10px 18px; /* Similar padding as the Print button */
    font-size: 0.95rem; /* Matching font size */
    text-align: center; /* Center text */
    border-radius: 5px; /* Smooth edges */
    cursor: pointer; /* Pointer cursor */
    transition: background-color 0.3s ease, box-shadow 0.2s ease; /* Smooth hover effects */
}

.cancel-button:hover {
    background-color: #c82333; /* Darker red for hover effect */
    box-shadow: 0 3px 10px rgba(0, 0, 0, 0.15); /* Hover shadow effect */
}

a.button {
    margin-top: 20px;
    display: inline-block;
    text-align: center;
    font-size: 1rem;
}

p {
    font-size: 1rem;
}

@media (max-width: 768px) {
    .ticket {
        padding: 15px;
    }

    .ticket-content h2 {
        font-size: 1rem;
    }

    .button {
        padding: 8px 15px;
        font-size: 0.9rem;
    }
}


    </style>
    <script>
        function printTicket(ticketId) {
            const ticket = document.getElementById(ticketId).innerHTML;
            const originalContent = document.body.innerHTML;

            document.body.innerHTML = ticket;
            window.print();
            document.body.innerHTML = originalContent;
        }
    </script>
</head>
<body>
<?php include '../MainPage/navbar.php'; // Adjust the path if navbar.php is in a different directory ?>
    <div class="content">
        <h1>My Tickets</h1>
        <?php if (!empty($bookings)): ?>
            <?php foreach ($bookings as $index => $booking): ?>
                <div class="ticket" id="ticket-<?php echo $index; ?>">
                    <div class="ticket-content">
                        <h2>Flight Details</h2>
                        <p><strong>Flight Number:</strong> <?php echo htmlspecialchars($booking['flight_number']); ?></p>
                        <p><strong>Class Type:</strong> <?php echo htmlspecialchars($booking['class_type']); ?></p>
                        <p><strong>Selected Seats:</strong> <?php echo htmlspecialchars($booking['selected_seats']); ?></p>
                        <p><strong>Email:</strong> <?php echo htmlspecialchars($booking['email']); ?></p>
                        <p><strong>Phone Number:</strong> <?php echo htmlspecialchars($booking['phone_number']); ?></p>
                        <p><strong>Total Price:</strong> NPR <?php echo number_format($booking['total_price'], 2); ?></p>
                        <p><strong>Departure Time:</strong> <?php echo htmlspecialchars($booking['departure_time']); ?></p>
                        <h2>Passenger Names</h2>
                        <ul class="passenger-list">
                            <?php 
                            // Retrieve passenger names for this specific booking
                            $passenger_query = "SELECT full_name FROM book_user WHERE user_id = '$user_id' AND flight_number = '{$booking['flight_number']}' AND class_type = '{$booking['class_type']}' AND selected_seats = '{$booking['selected_seats']}'";
                            $passenger_result = mysqli_query($conn, $passenger_query);
                            if ($passenger_result && mysqli_num_rows($passenger_result) > 0) {
                                while ($passenger = mysqli_fetch_assoc($passenger_result)) {
                                    echo "<li>" . htmlspecialchars($passenger['full_name']) . "</li>";
                                }
                            } else {
                                echo "<li>No passengers found for this booking.</li>";
                            }
                            ?>
                        </ul>
                    </div>
                    <div class="ticket-actions">
                        <?php if ($booking['status'] == 'confirmed'): ?>
                            <p><strong>Status:</strong> Confirmed</p>
                            <a href="generate_pdf.php?flight_number=<?php echo $booking['flight_number']; ?>&class_type=<?php echo $booking['class_type']; ?>&selected_seats=<?php echo $booking['selected_seats']; ?>" class="button download-button">Download PDF</a>
                        <?php elseif ($booking['status'] == 'canceled' && ($current_time - $booking['updated_timestamp']) < 3600): ?>
                            <p><strong>Status:</strong> Canceled - This booking was canceled within the last hour.</p>
                        <?php elseif ($booking['status'] == 'pending'): ?>
                            <form method="POST" action="cancel_booking.php">
                                <input type="hidden" name="flight_number" value="<?php echo htmlspecialchars($booking['flight_number']); ?>">
                                <input type="hidden" name="class_type" value="<?php echo htmlspecialchars($booking['class_type']); ?>">
                                <input type="hidden" name="selected_seats" value="<?php echo htmlspecialchars($booking['selected_seats']); ?>">
                                <button type="submit" class="button cancel-button">Cancel Booking</button>
                            </form>
                        <?php endif; ?>
                    </div>

                </div>
            <?php endforeach; ?>
            <a href="Home.html" class="button">Home</a>
        <?php else: ?>
            <p>No tickets found for your account.</p>
            <a href="home.php" class="button">Home</a>
        <?php endif; ?>
    </div>
    <?php mysqli_close($conn); ?>
    <?php include '../MainPage/footer.php'; ?>
</body>
</html>
            