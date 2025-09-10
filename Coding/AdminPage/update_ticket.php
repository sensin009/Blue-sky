<?php
include '../LoginPage/connect.php';
session_start();

$message = '';

// Handle flight update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_flight'])) {
    $flight_id = $_POST['flight_id'];
    $flight_number = $_POST['flight_number'];
    $departure_city = $_POST['departure_city'];
    $destination_city = $_POST['destination_city'];
    $departure_time = $_POST['departure_time'];
    $price_per_adult = $_POST['price_per_adult'];
    $price_per_child = $_POST['price_per_child'];
    $class_type = $_POST['class_type'];

    $sql = "UPDATE flights SET flight_number='$flight_number', departure_city='$departure_city', destination_city='$destination_city', departure_time='$departure_time', price_per_adult='$price_per_adult', price_per_child='$price_per_child', class_type='$class_type' WHERE id='$flight_id'";

    if (mysqli_query($conn, $sql)) {
        $message = "Flight updated successfully!";
    } else {
        $message = "Error updating flight: " . mysqli_error($conn);
    }
}

// Handle flight deletion
if (isset($_GET['delete'])) {
    $flight_id = $_GET['delete'];
    $sql = "DELETE FROM flights WHERE id='$flight_id'";

    if (mysqli_query($conn, $sql)) {
        $message = "Flight deleted successfully!";
    } else {
        $message = "Error deleting flight: " . mysqli_error($conn);
    }
}

// Fetch flights data with seat information
$result = mysqli_query($conn, "
    SELECT flights.*, 
           (SELECT COUNT(*) FROM seats 
            WHERE seats.flight_number = flights.flight_number 
            AND seats.is_available = 1 
            AND seats.seat_number NOT IN 
                (SELECT book_user.selected_seats FROM book_user 
                 WHERE book_user.flight_number = seats.flight_number
                 AND book_user.class_type = seats.class_type
                 AND book_user.status != 'canceled')
           ) AS available_seats 
    FROM flights
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Flights</title>
    <link rel="stylesheet" href="../AdminPage/Admin.css">
    <style>
        /* Table Styles */
table {
    width: 100%;
    border-collapse: collapse;
    margin: 20px 0;
    font-size: 16px;
    text-align: left;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    border-radius: 8px;
    overflow: hidden;
}

table th,
table td {
    padding: 12px 15px;
}

table th {
    background-color: #007bff;
    color: white;
    font-weight: bold;
    text-transform: uppercase;
}

table tr {
    border-bottom: 1px solid #dddddd;
}

table tr:nth-of-type(even) {
    background-color: #f8f9fa;
}

table tr:last-of-type {
    border-bottom: 2px solid #007bff;
}

table tr:hover {
    background-color: #f1f1f1;
}

/* Input and Select Styles */
table input[type="text"],
table input[type="number"],
table input[type="datetime-local"],
table select {
    width: 100%;
    padding: 8px;
    border: 1px solid #ccc;
    border-radius: 4px;
    font-size: 14px;
    box-sizing: border-box;
}

table select {
    appearance: none;
    background-color: white;
}

/* Button Styles */
table button {
    background-color: #28a745;
    color: white;
    border: none;
    padding: 8px 12px;
    border-radius: 4px;
    cursor: pointer;
    font-size: 14px;
    transition: background-color 0.3s ease;
}

table button:hover {
    background-color: #218838;
}

/* Delete Link Styles */
table a {
    color: #dc3545;
    text-decoration: none;
    font-size: 14px;
    margin-left: 10px;
    transition: color 0.3s ease;
}

table a:hover {
    color: #c82333;
}

/* Message Styles */
.message {
    padding: 10px;
    background-color: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
    border-radius: 4px;
    margin-bottom: 20px;
    text-align: center;
}
    </style>
</head>
<body>
<div class="sidebar">
    <h2>Update Flights</h2>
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
    <h1>Manage Flights</h1>
    <?php if ($message): ?>
        <p class="message"><?php echo $message; ?></p>
    <?php endif; ?>

    <table>
        <tr>
            <th>Flight Number</th>
            <th>Departure City</th>
            <th>Destination City</th>
            <th>Departure Time</th>
            <th>Price Per Adult</th>
            <th>Price Per Child</th>
            <th>Class Type</th>
            <th>Available Seats</th>
            <th>Actions</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <tr>
                <form method="POST" action="">
                    <input type="hidden" name="flight_id" value="<?php echo $row['id']; ?>">
                    <td><input type="text" name="flight_number" value="<?php echo $row['flight_number']; ?>"></td>
                    <td><input type="text" name="departure_city" value="<?php echo $row['departure_city']; ?>"></td>
                    <td><input type="text" name="destination_city" value="<?php echo $row['destination_city']; ?>"></td>
                    <td><input type="datetime-local" name="departure_time" value="<?php echo $row['departure_time']; ?>"></td>
                    <td><input type="number" name="price_per_adult" step="0.01" value="<?php echo $row['price_per_adult']; ?>"></td>
                    <td><input type="number" name="price_per_child" step="0.01" value="<?php echo $row['price_per_child']; ?>"></td>
                    <td>
                        <select name="class_type">
                            <option value="Economy" <?php if ($row['class_type'] == 'Economy') echo 'selected'; ?>>Economy</option>
                            <option value="Business" <?php if ($row['class_type'] == 'Business') echo 'selected'; ?>>Business</option>
                            <option value="First" <?php if ($row['class_type'] == 'First') echo 'selected'; ?>>First</option>
                        </select>
                    </td>
                    <td><?php echo $row['available_seats']; ?></td>
                    <td>
                        <button type="submit" name="update_flight">Update</button>
                        <a href="?delete=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure?');">Delete</a>
                    </td>
                </form>
            </tr>
        <?php endwhile; ?>
    </table>
</div>
</body>
</html>
<?php
mysqli_close($conn);
?>