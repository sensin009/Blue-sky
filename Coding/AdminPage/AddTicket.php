<?php
include '../LoginPage/connect.php';
session_start();

$message = '';

// Handle form submission for adding a new flight and seats
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_flight'])) {
    // Capture form data
    $flight_number = $_POST['flight_number'];
    $departure_city = $_POST['departure_city'];
    $destination_city = $_POST['destination_city'];
    $departure_time = $_POST['departure_time'];
    $price_per_adult = $_POST['price_per_adult'];
    $price_per_child = $_POST['price_per_child'];
    $class_type = $_POST['class_type'];
    $total_seats = (int)$_POST['total_seats'];

    // Check if departure_time is in the future
    $current_time = date('Y-m-d H:i:s');
    if ($departure_time <= $current_time) {
        echo "<script>alert('Departure time must be in the future.');</script>";
    } else {
        // Check if a flight with the same flight number and class type already exists
        $check_sql = "SELECT * FROM flights WHERE flight_number = '$flight_number' AND class_type = '$class_type'";
        $check_result = mysqli_query($conn, $check_sql);

        if (mysqli_num_rows($check_result) > 0) {
            echo "<script>alert('A flight with the same flight number and class type already exists.');</script>";
        } else {
            // Construct the SQL query to insert the flight
            $sql = "INSERT INTO flights (flight_number, departure_city, destination_city, departure_time, price_per_adult, price_per_child, class_type)
                    VALUES ('$flight_number', '$departure_city', '$destination_city', '$departure_time', '$price_per_adult', '$price_per_child', '$class_type')";

            // Execute the query to insert the flight
            if (mysqli_query($conn, $sql)) {
                // Determine seat prefix and layout based on class type
                $seat_prefix = '';
                $seats_per_row = 0;
                $row_count = 0;

                switch ($class_type) {
                    case 'Economy':
                        $seat_prefix = 'E';
                        $seats_per_row = 6;
                        break;
                    case 'Business':
                        $seat_prefix = 'B';
                        $seats_per_row = 4;
                        break;
                    case 'First':
                        $seat_prefix = 'F';
                        $seats_per_row = 4;
                        break;
                }

                // Loop to add the specified number of seats
                for ($i = 1; $i <= $total_seats; $i++) {
                    $row_number = ceil($i / $seats_per_row);
                    $seat_number = $seat_prefix . $row_number . '-' . (($i - 1) % $seats_per_row + 1);

                    // Insert seat into the database
                    $query = "INSERT INTO seats (flight_number, seat_number, class_type) VALUES ('$flight_number', '$seat_number', '$class_type')";

                    if (!mysqli_query($conn, $query)) {
                        $message .= "Error adding seat number $seat_number: " . mysqli_error($conn) . "<br>";
                    }
                }
                if (empty($message)) {
                    echo "<script>alert('New flight and seats added successfully!!');</script>";
                }
            } else {
                echo "Error: " . mysqli_error($conn);
            }
        }
    }
}

// Close the database connection
mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../AdminPage/Ticket.css">
    <link rel="stylesheet" href="../AdminPage/Admin.css">
    <link rel="stylesheet" href="../AdminPage/seat.css">
    <script>
        function setMinDate() {
            const today = new Date();
            const year = today.getFullYear();
            const month = String(today.getMonth() + 1).padStart(2, '0');
            const day = String(today.getDate()).padStart(2, '0');

            const minDate = `${year}-${month}-${day}T00:00`;
            document.getElementById('departure_time').setAttribute('min', minDate);
        }

        window.onload = setMinDate;

        function validateForm() {
            const departureTime = new Date(document.getElementById('departure_time').value);
            const now = new Date();

            if (departureTime <= now) {
                alert("Departure time must be in the future.");
                return false;
            }

            return true;
        }
    </script>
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
            <a href="../MainPage/logout.php">
                <button class="logout-button">Logout</button>
            </a>
        </div>
    </div>

    <h1>Add New Flight and Seats</h1>
    <form method="POST" action="" onsubmit="return validateForm()">
        <div class="form-group">
            <label for="class_type">Class Type:</label>
            <select id="class_type" name="class_type" required>
                <option value="Economy">Economy</option>
                <option value="Business">Business</option>
                <option value="First">First Class</option>
            </select>
        </div>

        <div class="form-group">
            <label for="flight_number">Flight Number:</label>
            <input type="text" id="flight_number" name="flight_number" required>
        </div>

        <div class="form-group">
            <label for="departure_city">Departure City:</label>
            <input type="text" id="departure_city" name="departure_city" required>
        </div>

        <div class="form-group">
            <label for="destination_city">Destination City:</label>
            <input type="text" id="destination_city" name="destination_city" required>
        </div>

        <div class="form-group">
            <label for="departure_time">Departure Time:</label>
            <input type="datetime-local" id="departure_time" name="departure_time" required>
        </div>

        <div class="form-group">
            <label for="price_per_adult">Price Per Adult:</label>
            <input type="number" step="0.01" id="price_per_adult" name="price_per_adult" required>
        </div>

        <div class="form-group">
            <label for="price_per_child">Price Per Child:</label>
            <input type="number" step="0.01" id="price_per_child" name="price_per_child" required>
        </div>

        <div class="form-group">
            <label for="total_seats">Total Number of Seats:</label>
            <input type="number" id="total_seats" name="total_seats" min="1" required>
        </div>

        <div class="form-group">
            <button type="submit" name="add_flight">Add Flight and Seats</button>
        </div>
    </form>

    <?php if ($message): ?>
        <p class="message"><?php echo $message; ?></p>
    <?php endif; ?>
</div>
</body>
</html>
