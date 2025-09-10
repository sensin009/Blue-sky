<?php
session_start();
$pidx = $_GET['pidx'] ?? null;

if ($pidx) {
    $curl = curl_init();
    curl_setopt_array($curl, [
        CURLOPT_URL => 'https://a.khalti.com/api/v2/epayment/lookup/',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => json_encode(['pidx' => $pidx]),
        CURLOPT_HTTPHEADER => [
            'Authorization: Key live_secret_key_d4ea2270bbf64648bb4c670585d20ddd',
            'Content-Type: application/json',
        ],
    ]);

    $response = curl_exec($curl);
    curl_close($curl);

    $responseArray = json_decode($response, true);
    if ($responseArray['status'] === 'Completed') {
        header("Location: process_booking.php"); // Redirect to booking logic
        exit();
    } else {
        header("Location: select_seat.php"); // Redirect to seat selection on failure
        exit();
    }
}
?>
