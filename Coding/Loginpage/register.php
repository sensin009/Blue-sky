<?php 
session_start(); // Start the session at the beginning of the script

include 'connect.php';
$error_message = '';

if (isset($_POST['register'])) {
    $firstName = $_POST['fname'];
    $lastName = $_POST['lname'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $warning_msg = array();

    // Hash the password using password_hash for better security
    $hashedPassword = md5($password);
    $checkEmail = "SELECT * FROM users WHERE email='$email'";
    $result = $conn->query($checkEmail);
    if ($result->num_rows > 0) {
        $error_message = 'Email Address Already Exists!';
    } else {
        // Insert query if all validations pass
        $insertQuery = "INSERT INTO users (fname, lname, email, password, created_at, updated_at)
                        VALUES ('$firstName', '$lastName', '$email', '$hashedPassword', NOW(), NOW())";
        if ($conn->query($insertQuery) === TRUE) {
            echo "<script>alert('Registration successful!'); window.location.href = 'login.php';</script>";
        } else {
            $error_message = 'Error: ' . $conn->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register || Blue Sky</title>
  <link rel="stylesheet" href="login.css">
  <style>
    .modal {
        display: none; /* Hidden by default */
        position: fixed; /* Stay in place */
        z-index: 1; /* Sit on top */
        left: 0;
        top: 0;
        width: 100%; /* Full width */
        height: 100%; /* Full height */
        overflow: auto; /* Enable scroll if needed */
        background-color: rgb(0,0,0); /* Fallback color */
        background-color: rgba(0,0,0,0.4); /* Black w/ opacity */
        padding-top: 60px;
    }

    .modal-content {
        background-color: #fefefe;
        margin: 5% auto; /* 15% from the top and centered */
        padding: 20px;
        border: 1px solid #888;
        width: 80%; /* Could be more or less, depending on screen size */
        border-radius: 10px;
    }

    .close {
        color: #aaa;
        float: right;
        font-size: 28px;
        font-weight: bold;
    }

    .close:hover,
    .close:focus {
        color: black;
        text-decoration: none;
        cursor: pointer;
    }
  </style>
  <script>
    // JavaScript function for client-side validation
    function validateForm() {
      const fname = document.getElementById("fname").value;
      const lname = document.getElementById("lname").value;
      const email = document.getElementById("email").value;
      const password = document.getElementById("password").value;
      const namePattern = /^[a-zA-Z-' ]+$/;
      const emailPattern = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,6}$/;

      // Validate first name
      if (!namePattern.test(fname)) {
        alert("First name can only contain letters and whitespace.");
        return false;
      }

      // Validate last name
      if (!namePattern.test(lname)) {
        alert("Last name can only contain letters and whitespace.");
        return false;
      }

      // Validate email
      if (!emailPattern.test(email)) {
        alert("Invalid email format.");
        return false;
      }

      // Validate password length
      if (password.length < 8) {
        alert("Password must be at least 8 characters long.");
        return false;
      }

      return true; // Submit the form if everything is valid
    }
  </script>
</head>
<body>
  <div class="wrapper">
    <form action="register.php" method="POST" onsubmit="return validateForm()">
      <h2>Register</h2>

      <div class="input-field">
        <input type="text" name="fname" id="fname" required>
        <label for="fname">Enter your first name</label>
      </div>

      <div class="input-field">
        <input type="text" name="lname" id="lname" required>
        <label for="lname">Enter your last name</label>
      </div>

      <div class="input-field">
        <input type="email" name="email" id="email" required>
        <label for="email">Enter your email</label>
      </div>

      <div class="input-field">
        <input type="password" name="password" id="password" required>
        <label for="password">Enter your password</label>
      </div>

      <button type="submit" name="register">Register</button>
      <div class="login">
        <p>Already have an account? <a href="login.php">Register</a></p>
      </div>
    </form>
  </div>

  <!-- Modal for Error Message -->
  <?php if (!empty($error_message)): ?>
      <div id="errorModal" class="modal">
          <div class="modal-content">
              <span class="close" onclick="document.getElementById('errorModal').style.display='none'">&times;</span>
              <p><?php echo $error_message; ?></p>
          </div>
      </div>
      <script>
          // Display the error modal
          document.getElementById('errorModal').style.display = 'block';
      </script>
  <?php endif; ?>

</body>
</html>
