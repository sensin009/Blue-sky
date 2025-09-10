<?php
session_start();
include '../LoginPage/connect.php';

// Check if the form was submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Retrieve form data
    $flight_number = mysqli_real_escape_string($conn, $_POST['flight_number']);
    $class_type = mysqli_real_escape_string($conn, $_POST['class_type']);
    $selected_seats = mysqli_real_escape_string($conn, $_POST['selected_seats']);
    $adultCount = (int)$_POST['adultCount'];
    $childCount = (int)$_POST['childCount'];
    $total_count = $adultCount + $childCount;

    // Ensure the session user_id is set
    if (isset($_SESSION['user_id'])) {
        $user_id = $_SESSION['user_id'];
    } else {
        echo "User ID not found in session.";
        exit;
    }

    // Retrieve contact info
    $email = isset($_POST['email']) ? mysqli_real_escape_string($conn, $_POST['email']) : '';
    $phone_number = isset($_POST['phone_number']) ? mysqli_real_escape_string($conn, $_POST['phone_number']) : '';

    // Insert all user information into the book_user table
    for ($i = 0; $i < $total_count; $i++) {
        $full_name = '';

        if ($i < $adultCount && isset($_POST['full_name_adult'][$i])) {
            $full_name = mysqli_real_escape_string($conn, $_POST['full_name_adult'][$i]);
        } elseif ($i >= $adultCount && isset($_POST['full_name_child'][$i - $adultCount])) {
            $full_name = mysqli_real_escape_string($conn, $_POST['full_name_child'][$i - $adultCount]);
        }

        if ($full_name !== '') {
            $query = "INSERT INTO book_user (user_id, full_name, email, phone_number, flight_number, class_type, selected_seats)
                      VALUES ('$user_id', '$full_name', '$email', '$phone_number', '$flight_number', '$class_type', '$selected_seats')";

            if (!mysqli_query($conn, $query)) {
                echo "Error: " . mysqli_error($conn) . "<br>";
            }
        }
    }

    // Close the connection
    mysqli_close($conn);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Information</title>
    <!-- <link rel="stylesheet" href="../MainPage/home.css"> -->
    <style>
        body {
            font-family: 'poppins', sans-serif;
            background-color: #f4f4f4;
            color: #333;
            margin: 0;
            padding: 0;
        }

        .content {
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }

        h1 {
            text-align: center;
            color: #333;
            font-size: 2rem;
            margin-bottom: 20px;
        }

        h2 {
            color: #555;
            font-size: 1.5rem;
            margin-bottom: 10px;
        }

        .form-control {
            margin-bottom: 15px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }

        input[type="text"],
        input[type="email"],
        input[type="tel"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 1rem;
        }

        input[type="text"]:focus,
        input[type="email"]:focus,
        input[type="tel"]:focus {
            border-color: #007bff;
            outline: none;
            box-shadow: 0 0 5px rgba(0, 123, 255, 0.5);
        }

        .button {
            display: inline-block;
            padding: 10px 20px;
            background-color: #007bff;
            color: #fff;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s ease;
        }

        .button:hover {
            background-color: #0056b3;
        }

        .success {
            color: green;
        }

        .error {
            color: red;
        }

        .error-message {
            color: red;
            font-size: 0.9rem;
        }
    </style>
    <script>
        function validateForm() {
            let valid = true;
            const requiredFields = document.querySelectorAll("input[required]");
            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    field.nextElementSibling.textContent = "This field is required.";
                    valid = false;
                } else {
                    field.nextElementSibling.textContent = "";
                }
            });

            // Validate email format
            const email = document.getElementById("email").value.trim();
            const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailPattern.test(email)) {
                document.getElementById("emailError").textContent = "Please enter a valid email.";
                valid = false;
            } else {
                document.getElementById("emailError").textContent = "";
            }

            // Validate phone number format
            const phoneNumber = document.getElementById("phone_number").value.trim();
            const phonePattern = /^\d{10}$/;
            if (!phonePattern.test(phoneNumber)) {
                document.getElementById("phoneError").textContent = "Please enter a valid 10-digit phone number.";
                valid = false;
            } else {
                document.getElementById("phoneError").textContent = "";
            }

            return valid;
        }
    </script>
</head>
<body>
    <div class="content">
        <h1>Enter Your Information</h1>
        <form method="POST" action="booked.php" onsubmit="return validateForm();">
            <?php if ($adultCount > 0): ?>
                <h2>Adults</h2>
                <?php for ($i = 0; $i < $adultCount; $i++): ?>
                    <div class="form-control">
                        <label for="full_name_adult_<?php echo $i; ?>">Adult Full Name:</label>
                        <input type="text" id="full_name_adult_<?php echo $i; ?>" name="full_name_adult[]" placeholder="Full Name" required>
                        <span class="error-message"></span>
                    </div>
                <?php endfor; ?>
            <?php endif; ?>

            <?php if ($childCount > 0): ?>
                <h2>Children</h2>
                <?php for ($i = 0; $i < $childCount; $i++): ?>
                    <div class="form-control">
                        <label for="full_name_child_<?php echo $i; ?>">Child Full Name:</label>
                        <input type="text" id="full_name_child_<?php echo $i; ?>" name="full_name_child[]" placeholder="Full Name" required>
                        <span class="error-message"></span>
                    </div>
                <?php endfor; ?>
            <?php endif; ?>
            
            <div class="form-control">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" placeholder="Email" required>
                <span id="emailError" class="error-message"></span>
            </div>
            <div class="form-control">
                <label for="phone_number">Phone Number:</label>
                <input type="tel" id="phone_number" name="phone_number" placeholder="Phone Number" required>
                <span id="phoneError" class="error-message"></span>
            </div>
            <input type="hidden" name="flight_number" value="<?php echo htmlspecialchars($_POST['flight_number']); ?>">
            <input type="hidden" name="class_type" value="<?php echo htmlspecialchars($_POST['class_type']); ?>">
            <input type="hidden" name="selected_seats" value="<?php echo htmlspecialchars($_POST['selected_seats']); ?>">
            <input type="hidden" name="adultCount" value="<?php echo htmlspecialchars($_POST['adultCount']); ?>">
            <input type="hidden" name="childCount" value="<?php echo htmlspecialchars($_POST['childCount']); ?>">
            <input type="hidden" name="user_id" value="<?php echo htmlspecialchars($_SESSION['user_id']); ?>">
            <button type="submit" class="button">Submit Information</button>
        </form>
    </div>
    <?php include '../MainPage/footer.php'; ?>
</body>
</html>
