<?php
session_start();
include '../LoginPage/connect.php';

// Ensure the user is logged in
if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
} else {
    echo "User not logged in.";
    exit;
}

// Check if the form was submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Retrieve and sanitize form data
    $flight_number = mysqli_real_escape_string($conn, $_POST['flight_number']);
    $class_type = mysqli_real_escape_string($conn, $_POST['class_type']);
    $selected_seats = mysqli_real_escape_string($conn, $_POST['selected_seats']);
    
    // Check if any bookings exist for the given flight, class type, and selected seats
    $check_query = "SELECT * FROM book_user WHERE flight_number = '$flight_number' AND class_type = '$class_type' AND selected_seats = '$selected_seats' AND user_id = '$user_id'";
    $check_result = mysqli_query($conn, $check_query);
    
    if ($check_result && mysqli_num_rows($check_result) > 0) {
        // Delete all bookings for the specified flight, class type, and selected seats
        $delete_query = "DELETE FROM book_user WHERE flight_number = '$flight_number' AND class_type = '$class_type' AND selected_seats = '$selected_seats' AND user_id = '$user_id'";
        if (mysqli_query($conn, $delete_query)) {
            echo "All bookings for flight $flight_number in $class_type class with seats $selected_seats have been cancelled successfully. <a href='../MainPage/my_ticket.php'>Go back to My Tickets</a>";
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    } else {
        echo "No bookings found for this flight or you do not have permission to cancel.";
    }
    
    // Close the connection
    mysqli_close($conn);
} else {
    echo "Invalid request.";
}
?>
