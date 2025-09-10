<?php
require('../MainPage/fpdf.php');

class PDF extends FPDF {
    // Page header
    function Header() {
        // Logo
        $this->Image('../HomePage/BlueSky.jpg', 10, 6, 30);
        $this->SetFont('Arial', 'B', 12);
        $this->Cell(80);
        $this->Cell(30, 10, 'Blue Sky Airlines Ticket', 0, 0, 'C');
        $this->Ln(20);
    }

    // Page footer
    function Footer() {
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 8);
        $this->Cell(0, 10, 'Page ' . $this->PageNo() . '/{nb}', 0, 0, 'C');
    }
}

session_start();
include '../LoginPage/connect.php';

// Ensure the user is logged in
if (isset($_SESSION['user_id'])) {
    $user_id = mysqli_real_escape_string($conn, $_SESSION['user_id']);
    $flight_number = mysqli_real_escape_string($conn, $_GET['flight_number']);
    $class_type = mysqli_real_escape_string($conn, $_GET['class_type']);
    $selected_seats = mysqli_real_escape_string($conn, $_GET['selected_seats']);

    // Retrieve booking details
    $booking_query = "
        SELECT 
            b.flight_number, 
            b.class_type, 
            b.selected_seats, 
            b.email, 
            b.phone_number, 
            b.total_price, 
            f.departure_time,
            b.status
        FROM 
            book_user b
        JOIN 
            flights f ON b.flight_number = f.flight_number 
        WHERE 
            b.user_id = '$user_id'
            AND b.flight_number = '$flight_number'
            AND b.class_type = '$class_type'
            AND b.selected_seats = '$selected_seats'
    ";
    $booking_result = mysqli_query($conn, $booking_query);

    if ($booking_result && mysqli_num_rows($booking_result) > 0) {
        $booking = mysqli_fetch_assoc($booking_result);

        // Create PDF
        $pdf = new PDF();
        $pdf->AliasNbPages();
        $pdf->AddPage();
        $pdf->SetFont('Arial', 'B', 16);
        $pdf->Cell(0, 10, 'Blue Sky Airlines Ticket', 0, 1, 'C');
        $pdf->Ln(10);
        
        $pdf->SetFont('Arial', '', 12);
        $pdf->Cell(0, 10, 'Flight Number: ' . $booking['flight_number'], 0, 1);
        $pdf->Cell(0, 10, 'Class Type: ' . $booking['class_type'], 0, 1);
        $pdf->Cell(0, 10, 'Selected Seats: ' . $booking['selected_seats'], 0, 1);
        $pdf->Cell(0, 10, 'Email: ' . $booking['email'], 0, 1);
        $pdf->Cell(0, 10, 'Phone Number: ' . $booking['phone_number'], 0, 1);
        $pdf->Cell(0, 10, 'Total Price: NPR ' . number_format($booking['total_price'], 2), 0, 1);
        $pdf->Cell(0, 10, 'Departure Time: ' . $booking['departure_time'], 0, 1);
        $pdf->Ln(10);

        // Retrieve passenger names for this specific booking
        $passenger_query = "
            SELECT full_name 
            FROM book_user 
            WHERE user_id = '$user_id' 
            AND flight_number = '$flight_number' 
            AND class_type = '$class_type' 
            AND selected_seats = '$selected_seats'
        ";
        $passenger_result = mysqli_query($conn, $passenger_query);
        if ($passenger_result && mysqli_num_rows($passenger_result) > 0) {
            $pdf->SetFont('Arial', 'B', 14);
            $pdf->Cell(0, 10, 'Passenger Names:', 0, 1);
            $pdf->SetFont('Arial', '', 12);
            while ($passenger = mysqli_fetch_assoc($passenger_result)) {
                $pdf->Cell(0, 10, $passenger['full_name'], 0, 1);
            }
        }

        // Output the PDF
        $pdf->Output('D', 'ticket.pdf');
    } else {
        echo "No booking found.";
    }
} else {
    echo "User not logged in.";
}
?>
