<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include '../LoginPage/connect.php';

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    echo "User not logged in.";
    exit;
}

$adultCount = isset($_POST['adultCount']) ? (int)$_POST['adultCount'] : 0;
$childCount = isset($_POST['childCount']) ? (int)$_POST['childCount'] : 0;
$total_count = $adultCount + $childCount;

// Handle POST request
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Retrieve and sanitize input data
    $flight_number = mysqli_real_escape_string($conn, $_POST['flight_number']);
    $class_type = mysqli_real_escape_string($conn, $_POST['class_type']);
    $selected_seats = is_array($_POST['selected_seats']) ? $_POST['selected_seats'] : explode(',', $_POST['selected_seats']);
    $selected_seats_json = json_encode($selected_seats); // Save as JSON encoded string
    $user_id = $_SESSION['user_id'];
    $username = isset($_SESSION['username']) ? $_SESSION['username'] : 'Guest';
    $email = isset($_POST['email']) ? mysqli_real_escape_string($conn, $_POST['email']) : '';
    $phone_number = isset($_POST['phone_number']) ? mysqli_real_escape_string($conn, $_POST['phone_number']) : '';

    // Store booking details in session
    $_SESSION['flight_number'] = $flight_number;
    $_SESSION['class_type'] = $class_type;
    $_SESSION['selected_seats'] = $selected_seats;
    $_SESSION['email'] = $email;
    $_SESSION['phone_number'] = $phone_number;
    $_SESSION['total_count'] = $total_count;
    $_SESSION['adultCount'] = $adultCount;
    $_SESSION['childCount'] = $childCount;

    // Fetch the price from the flights table
    $priceQuery = "SELECT price_per_adult, price_per_child FROM flights WHERE flight_number = '$flight_number' AND class_type = '$class_type'";
    $priceResult = mysqli_query($conn, $priceQuery);

    if ($priceResult && mysqli_num_rows($priceResult) > 0) {
        $priceRow = mysqli_fetch_assoc($priceResult);
        $pricePerSeat = $priceRow['price_per_adult'];
        $pricePerChild = $priceRow['price_per_child'];

        echo "Price per Adult: $pricePerSeat, Price per Child: $pricePerChild<br>";
    } else {
        echo "Price not found for the selected flight and class type.";
        exit;
    }

    // Calculate payment amount
    $amount = ($pricePerSeat * $adultCount + $pricePerChild * $childCount) * 100; // Convert to paisa

    // Print the calculated amount before validation
    echo "Calculated Amount (before validation, in paisa): $amount<br>";

   
    echo "Validated Amount (in paisa): $amount<br>";

    // Save booking information to the database
    $bookingQuery = "INSERT INTO book_user (user_id, full_name, email, phone_number, flight_number, class_type, selected_seats, status, total_price) VALUES ('$user_id', '$username', '$email', '$phone_number', '$flight_number', '$class_type', '$selected_seats_json', 'pending', '".($amount/100)."')";
    
    if (mysqli_query($conn, $bookingQuery)) {
        echo "Booking information saved successfully.<br>";
    } else {
        echo "Error: " . mysqli_error($conn) . "<br>";
        exit;
    }

    // Prepare data for Khalti API
    $khaltiData = [
        "return_url" => "http://localhost/BigProject/coding/MainPage/payment-response.php",
        "website_url" => "http://localhost/BigProject/",
        "amount" => $amount,
        "purchase_order_id" => uniqid("order_"),
        "purchase_order_name" => "Flight Ticket: Seats " . implode(', ', $selected_seats),
        "customer_info" => [
            "name" => $username,
            "email" => $email,
        ],
    ];

    // Initiate Khalti Payment
    $khaltiSecretKey = "d4ea2270bbf64648bb4c670585d20ddd"; // Use the correct key
    $curl = curl_init();
    curl_setopt_array($curl, [
        CURLOPT_URL => 'https://a.khalti.com/api/v2/epayment/initiate/',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => json_encode($khaltiData),
        CURLOPT_HTTPHEADER => [
            "Authorization: Key $khaltiSecretKey",
            "Content-Type: application/json",
        ],
    ]);

    $response = curl_exec($curl);
    $status_code = curl_getinfo($curl, CURLINFO_HTTP_CODE);
    $response_error = curl_error($curl);
    curl_close($curl);
    $responseArray = json_decode($response, true);

    echo '<pre>';
    print_r($responseArray);
    echo '</pre>';

    if ($status_code != 200) {
        echo 'Error: ' . $response_error;
    }

    if (isset($responseArray['payment_url'])) {
        // Redirect to the payment page
        header("Location: " . $responseArray['payment_url']);
        exit;
    } else {
        $bookingMessage = isset($responseArray['error_message']) ? $responseArray['error_message'] : "Payment initiation failed. Please try again.";
        error_log("Khalti Payment Error: " . json_encode($responseArray));
        echo $bookingMessage;
    }
}
?>
