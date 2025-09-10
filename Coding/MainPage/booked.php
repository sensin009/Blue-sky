<?php
session_start();
include '../LoginPage/connect.php';

// Initialize booking success flag
$booking_success = false;

// Check if the booking was successful and retrieve booking details
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Retrieve form data
    $flight_number = mysqli_real_escape_string($conn, $_POST['flight_number']);
    $class_type = mysqli_real_escape_string($conn, $_POST['class_type']);
    $selected_seats = mysqli_real_escape_string($conn, $_POST['selected_seats']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone_number = mysqli_real_escape_string($conn, $_POST['phone_number']);

    // Ensure the session user_id is set
    if (!isset($_SESSION['user_id'])) {
        echo "User ID not found in session.";
        exit;
    }
    $user_id = $_SESSION['user_id'];

    // Retrieve passenger names
    $full_names = array_merge(
        $_POST['full_name_adult'] ?? [],
        $_POST['full_name_child'] ?? []
    );

    // Get the price for the selected class type and departure time
    $price_query = "SELECT price_per_adult, price_per_child, departure_time FROM flights WHERE flight_number = '$flight_number' AND class_type = '$class_type'";
    $price_result = mysqli_query($conn, $price_query);
    $price_row = mysqli_fetch_assoc($price_result);

    // Calculate total price based on the number of adults and children
    $adult_count = count($_POST['full_name_adult'] ?? []);
    $child_count = count($_POST['full_name_child'] ?? []);
    $total_price = ($price_row['price_per_adult'] * $adult_count) + ($price_row['price_per_child'] * $child_count);

    // Insert booking details for each passenger
    $booking_success = true; // Assume success until proven otherwise
    foreach ($full_names as $full_name) {
        $full_name = mysqli_real_escape_string($conn, $full_name);
        $query = "INSERT INTO book_user (user_id, full_name, email, phone_number, flight_number, class_type, selected_seats, total_price)
                  VALUES ('$user_id', '$full_name', '$email', '$phone_number', '$flight_number', '$class_type', '$selected_seats', '$total_price')";
        if (!mysqli_query($conn, $query)) {
            echo "Error: " . mysqli_error($conn) . "<br>";
            $booking_success = false; // Mark as failed if any query fails
            break; // Stop further processing if there is an error
        }
    }
    
    // Close database connection
    mysqli_close($conn);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Confirmation</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #e9ecef;
            color: #333;
            margin: 0;
            padding: 0;
        }

        .content {
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        h1 {
            font-size: 2rem;
            color: #007bff;
            margin-bottom: 20px;
        }

        .message {
            font-size: 1.2rem;
            margin-bottom: 20px;
            color: #28a745;
        }

        p {
            font-size: 1rem;
            color: #555;
            margin-bottom: 10px;
        }

        strong {
            font-weight: bold;
            color: #333;
        }

        .details {
            text-align: left;
            margin: 0 auto;
            max-width: 500px;
        }

        ul {
            list-style-type: none;
            padding: 0;
            margin: 10px 0;
        }

        li {
            font-size: 1rem;
            color: #555;
            margin-bottom: 5px;
        }

        .button {
            display: inline-block;
            padding: 10px 20px;
            background-color: #007bff;
            color: #fff;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            text-decoration: none;
            transition: background-color 0.3s ease, transform 0.2s;
        }

        .button:hover {
            background-color: #0056b3;
            transform: translateY(-2px);
        }

        .button:active {
            background-color: #003f7f;
        }
    </style>
</head>
<body>
    <div class="content">
        <?php if ($booking_success): ?>
            <h1>Booking Confirmation</h1>
            <p class="message">Your booking was successful! Here are your booking details:</p>
            <div class="details">
                <p><strong>Flight Number:</strong> <?php echo htmlspecialchars($flight_number); ?></p>
                <p><strong>Class Type:</strong> <?php echo htmlspecialchars($class_type); ?></p>
                <p><strong>Selected Seats:</strong> <?php echo htmlspecialchars($selected_seats); ?></p>
                <p><strong>Email:</strong> <?php echo htmlspecialchars($email); ?></p>
                <p><strong>Phone Number:</strong> <?php echo htmlspecialchars($phone_number); ?></p>
                <p><strong>Departure Time:</strong> <?php echo date('F j, Y, g:i a', strtotime($price_row['departure_time'])); ?></p>
                <p><strong>Passenger Names:</strong> <?php echo implode(', ', array_map('htmlspecialchars', $full_names)); ?></p>
                <p><strong>Total Price:</strong> NPR <?php echo number_format($total_price, 2); ?></p>
            </div>
            <a href="Home.php" class="button">Home</a>
        <?php else: ?>
            <h1>Booking Failed</h1>
            <p class="message">There was an error processing your booking. Please try again.</p>
            <a href="user_info.php" class="button">Try Again</a>
        <?php endif; ?>
    </div>
</body>
</html>
