<?php
// ESWA API credentials
define('ESWA_API_URL', 'https://api.eswa.com/v1/book'); // Replace with actual API URL
define('API_KEY', 'YOUR_API_KEY'); // Replace with your API key

// Function to book a flight
function bookFlight($flightData) {
    $ch = curl_init();

    curl_setopt($ch, CURLOPT_URL, ESWA_API_URL);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Authorization: Bearer ' . API_KEY
    ]);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($flightData));

    $response = curl_exec($ch);
    
    if (curl_errno($ch)) {
        // Handle error
        echo 'Error:' . curl_error($ch);
    } else {
        // Decode the response
        $responseData = json_decode($response, true);
        return $responseData;
    }

    curl_close($ch);
}

// Sample flight data (you can modify this based on your needs)
$flightData = [
    'departure' => 'New York',
    'destination' => 'London',
    'date' => '2024-12-25',
    'passengers' => 1,
    'class' => 'economy'
];

// Call the booking function and handle the response
$result = bookFlight($flightData);

if ($result) {
    // Process the result (e.g., show confirmation)
    echo 'Booking successful! Confirmation Number: ' . $result['confirmation_number'];
} else {
    echo 'Booking failed. Please try again.';
}
?>
