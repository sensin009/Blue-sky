<?php
session_start();
include '../LoginPage/connect.php';

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    die("User not logged in.");
}

$seats = [];
$booked_seats = [];
$flight_number = $class_type = '';
$total_count = $adultCount = $childCount = 0;

if ($_SERVER["REQUEST_METHOD"] === "GET" && isset($_GET['flight_number'], $_GET['class_type'], $_GET['adultCount'], $_GET['childCount'])) {
    $flight_number = mysqli_real_escape_string($conn, $_GET['flight_number']);
    $class_type = mysqli_real_escape_string($conn, $_GET['class_type']);
    $adultCount = (int) $_GET['adultCount'];
    $childCount = (int) $_GET['childCount'];
    $total_count = $adultCount + $childCount;

    // Fetch available seats
    $seat_query = "SELECT seat_number FROM seats WHERE flight_number = '$flight_number' AND class_type = '$class_type'";
    $seat_result = mysqli_query($conn, $seat_query);
    if ($seat_result) {
        while ($row = mysqli_fetch_assoc($seat_result)) {
            $seats[] = $row['seat_number'];
        }
    }

    // Fetch booked seats
    $booked_query = "SELECT selected_seats FROM book_user WHERE flight_number = '$flight_number' AND class_type = '$class_type' AND status != 'canceled'";
    $booked_result = mysqli_query($conn, $booked_query);
    if ($booked_result) {
        while ($row = mysqli_fetch_assoc($booked_result)) {
            $booked_seats = array_merge($booked_seats, explode(',', $row['selected_seats']));
        }
    }

    mysqli_close($conn);
} else {
    die("Invalid request parameters.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../MainPage/seat.css">
    <title>Select Seats</title>
</head>
<body>
    <?php include '../MainPage/navbar.php'; ?>
    <div class="content">
        <h1>Select Seats for Flight <?php echo htmlspecialchars($flight_number); ?> (<?php echo htmlspecialchars($class_type); ?> Class)</h1>
        <form id="seatSelectionForm" method="POST" action="user_info.php">
            <div class="seat-container">
                <?php if (!empty($seats)): ?>
                    <?php foreach ($seats as $seat): ?>
                        <?php $class = in_array($seat, $booked_seats) ? 'unavailable' : 'available'; ?>
                        <div class="seat <?php echo $class; ?>" data-seat="<?php echo $seat; ?>">
                            <?php echo $seat; ?>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>No seats available for this flight and class type.</p>
                <?php endif; ?>
            </div>

            <!-- Hidden Fields -->
            <input type="hidden" name="flight_number" value="<?php echo htmlspecialchars($flight_number); ?>">
            <input type="hidden" name="class_type" value="<?php echo htmlspecialchars($class_type); ?>">
            <input type="hidden" name="selected_seats" id="selected_seats">
            <input type="hidden" name="total_count" value="<?php echo $total_count; ?>">
            <input type="hidden" name="adultCount" value="<?php echo $adultCount; ?>">
            <input type="hidden" name="childCount" value="<?php echo $childCount; ?>">
            <input type="hidden" name="user_id" value="<?php echo htmlspecialchars($_SESSION['user_id']); ?>">

            <button type="submit" onclick="return validateSelection()" class="blue-button">Submit Selection</button>
        </form>
    </div>

    <script>
        const totalCount = <?php echo $total_count; ?>;
        const availableSeats = document.querySelectorAll('.seat.available');

        availableSeats.forEach(seat => {
            seat.addEventListener('click', () => {
                seat.classList.toggle('selected');
                updateSelectedSeats();
            });
        });

        function updateSelectedSeats() {
            const selectedSeats = [...document.querySelectorAll('.seat.selected')].map(seat => seat.dataset.seat);
            document.getElementById('selected_seats').value = selectedSeats.join(',');
        }

        function validateSelection() {
            if (document.querySelectorAll('.seat.selected').length !== totalCount) {
                alert(`Please select exactly ${totalCount} seats.`);
                return false;
            }
            return true;
        }
    </script>

    <?php include '../MainPage/footer.php'; ?>
</body>
</html>
