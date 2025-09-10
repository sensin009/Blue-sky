<?php
include '../LoginPage/connect.php';
session_start();

// Check if the form has been submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $flight_number = $_POST['flight_number'];
    $seat_number = $_POST['seat_number'];
    $user_name = $_POST['user_name'];
    $user_contact = $_POST['user_contact'];

    // Insert into bookings table
    $query = "INSERT INTO bookings (flight_number, seat_number, user_name, user_contact) VALUES ('$flight_number', '$seat_number', '$user_name', '$user_contact')";

    if ($conn->query($query) === TRUE) {
        // Update the seats table to mark the seat as booked
        $conn->query("UPDATE seats SET is_booked = 1 WHERE flight_number = '$flight_number' AND seat_number = '$seat_number'");
        echo "Booking confirmed! Your seat number is $seat_number.";
    } else {
        echo "Error: " . $conn->error;
    }
}

// Close the connection
$conn->close();
?>
