<?php
include '../LoginPage/connect.php'; // Include the database connection file

// Check if the form was submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Retrieve form data
    $departure = mysqli_real_escape_string($conn, $_POST['departure']);
    $destination = mysqli_real_escape_string($conn, $_POST['destination']);
    $departureDate = mysqli_real_escape_string($conn, $_POST['departureDate']);
    $adultCount = (int) $_POST['adultCount'];
    $childCount = (int) $_POST['childCount'];
    $classType = mysqli_real_escape_string($conn, $_POST['class_type']); // Get the class type

    // Get the current time and the time two hours from now
    $currentDateTime = date('Y-m-d H:i:s');
    $twoHoursLater = date('Y-m-d H:i:s', strtotime('+2 hours'));

    // Construct SQL query to find flights matching the search criteria and exclude flights within the next 2 hours
    $query = "SELECT flights.*, 
              (SELECT COUNT(*) FROM seats 
               WHERE seats.flight_number = flights.flight_number 
               AND seats.class_type = '$classType' 
               AND seats.is_available = 1 
               AND seats.seat_number NOT IN 
                   (SELECT book_user.selected_seats FROM book_user 
                    WHERE book_user.flight_number = seats.flight_number
                    AND book_user.class_type = seats.class_type
                    AND book_user.status != 'canceled')
              ) AS available_seats 
              FROM flights 
              WHERE departure_city = '$departure'
              AND destination_city = '$destination'
              AND DATE(departure_time) = '$departureDate'
              AND class_type = '$classType'
              AND departure_time > '$twoHoursLater'
              HAVING available_seats > 0"; // Filter out flights with zero available seats
              
    $result = mysqli_query($conn, $query);
    ?>

    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Flight Search Results</title>
        <link rel="stylesheet" href="search.css">
        <!-- <link rel="stylesheet" href="home.css"> -->
        <link href="https://cdn.jsdelivr.net/npm/remixicon@3.4.0/fonts/remixicon.css" rel="stylesheet" />
    </head>
    <body>
    <?php include '../MainPage/navbar.php'; // Adjust the path if navbar.php is in a different directory ?>

    <header class="section__container header__container">
    <section class="section__container results__container">
    <h3>Flight Search Results</h3>
    <?php
    // Display results in a table
    if (mysqli_num_rows($result) > 0) {
        echo "<table>
                <tr>
                    <th>Flight Number</th>
                    <th>Departure City</th>
                    <th>Destination City</th>
                    <th>Departure Time</th>
                    <th>Class Type</th>
                    <th>Price per Adult</th>
                    <th>Price per Child</th>
                    <th>Total Price</th>
                    <th>Available Seats</th>
                    <th>Action</th>
                </tr>";
        while ($row = mysqli_fetch_assoc($result)) {
            $total_price = ($row['price_per_adult'] * $adultCount) + ($row['price_per_child'] * $childCount);
            echo "<tr>
                    <td data-label='Flight Number'>" . htmlspecialchars($row['flight_number']) . "</td>
                    <td data-label='Departure City'>" . htmlspecialchars($row['departure_city']) . "</td>
                    <td data-label='Destination City'>" . htmlspecialchars($row['destination_city']) . "</td>
                    <td data-label='Departure Time'>" . date('g:i A', strtotime($row['departure_time'])) . "</td>
                    <td data-label='Class Type'>" . htmlspecialchars($row['class_type']) . "</td>
                    <td data-label='Price per Adult (NPR)'>NPR " . htmlspecialchars($row['price_per_adult']) . "</td>
                    <td data-label='Price per Child (NPR)'>NPR " . htmlspecialchars($row['price_per_child']) . "</td>
                    <td data-label='Total Price (NPR)'>NPR " . number_format($total_price, 2) . "</td>
                    <td data-label='Available Seats'>" . htmlspecialchars($row['available_seats']) . "</td>
                    <td>
                        <form action='select_seat.php' method='GET'>
                            <input type='hidden' name='flight_number' value='" . htmlspecialchars($row['flight_number']) . "'>
                            <input type='hidden' name='class_type' value='" . htmlspecialchars($row['class_type']) . "'>
                            <input type='hidden' name='adultCount' value='" . $adultCount . "'>
                            <input type='hidden' name='childCount' value='" . $childCount . "'>
                            <button type='submit' class='book-now'>Book Now</button> 
                        </form>
                    </td>
                </tr>";
        }
        echo "</table>";
    } else {
        echo "<p>No flights found for the specified criteria.</p>";
    }
    ?>
    </section>
    </header>
    <?php include '../MainPage/footer.php'; ?>
    </body>
    </html>
    <?php
    // Close the connection
    mysqli_close($conn);
}
?>