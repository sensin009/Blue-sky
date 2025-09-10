<?php
session_start();
include '../LoginPage/connect.php'; // Update with the correct path to your database connection file

// Ensure the admin is logged in
if (!isset($_SESSION['admin_id'])) {
    die("Please log in as an admin.");
}

// Check if the form was submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['user_id'], $_POST['flight_number'], $_POST['class_type'], $_POST['selected_seats'])) {
        $user_id = mysqli_real_escape_string($conn, $_POST['user_id']);
        $flight_number = mysqli_real_escape_string($conn, $_POST['flight_number']);
        $class_type = mysqli_real_escape_string($conn, $_POST['class_type']);
        $selected_seats = mysqli_real_escape_string($conn, $_POST['selected_seats']);

        // Update the booking status to 'confirmed'
        $update_query = "
            UPDATE book_user 
            SET status = 'confirmed' 
            WHERE user_id = '$user_id' 
              AND flight_number = '$flight_number' 
              AND class_type = '$class_type' 
              AND selected_seats = '$selected_seats'
        ";

        if (mysqli_query($conn, $update_query)) {
            // Redirect to bookings page after confirmation
            header("Location: ../AdminPage/admin_bookings.php?status=success");
            exit();
        } else {
            // Log error instead of showing it directly
            error_log("Error confirming booking: " . mysqli_error($conn));
            echo "<script>alert('Error confirming booking. Please try again later.');</script>";
        }
    } else {
        echo "<script>alert('Required data is missing.');</script>";
    }
} else {
    echo "<script>alert('Invalid request.');</script>";
}

mysqli_close($conn);
?>
