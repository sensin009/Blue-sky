<?php
session_start();
include '../LoginPage/connect.php'; // Update with the correct path to your database connection file

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    echo "Please log in as an admin.";
    exit;
}

// Handle add admin request
$error_message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_admin'])) {
    $fname = mysqli_real_escape_string($conn, $_POST['fname']);
    $lname = mysqli_real_escape_string($conn, $_POST['lname']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Hash the password for security

    // Check if the email already exists
    $check_email_query = "SELECT * FROM admin WHERE email = '$email'";
    $check_email_result = mysqli_query($conn, $check_email_query);

    if (mysqli_num_rows($check_email_result) > 0) {
        $error_message = "Error: Email address already exists.";
    } else {
        $add_admin_query = "INSERT INTO admin (fname, lname, email, password) VALUES ('$fname', '$lname', '$email', '$password')";

        if (mysqli_query($conn, $add_admin_query)) {
            echo "<script>alert('Admin added successfully');</script>";
        } else {
            $error_message = "Error adding admin: " . mysqli_error($conn);
        }
    }
}

// Retrieve all admin details from the admin table
$admin_query = "
    SELECT id, fname, lname, email 
    FROM admin
";
$admin_result = mysqli_query($conn, $admin_query);

if ($admin_result && mysqli_num_rows($admin_result) > 0) {
    $admins = mysqli_fetch_all($admin_result, MYSQLI_ASSOC);
} else {
    $admins = [];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Management</title>
    <link rel="stylesheet" href="Admin.css"> <!-- Link to your CSS file -->
    <style>
        .add-button, .save-button {
            padding: 5px 10px;
            background-color: #3498db;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
        }

        .add-button:hover, .save-button:hover {
            background-color: #2980b9;
        }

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
</head>
<body>
    <div class="sidebar">
        <h2>Admin Management</h2>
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
        <div class="content2">
            <div class="header">
                <h1>All Admins</h1>
                <button onclick="showAddAdminForm()" class="add-button">Add Admin</button>
            </div>
            <?php if (!empty($admins)): ?>
                <table>
                    <thead>
                        <tr>
                            <th>First Name</th>
                            <th>Last Name</th>
                            <th>Email</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($admins as $admin): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($admin['fname']); ?></td>
                                <td><?php echo htmlspecialchars($admin['lname']); ?></td>
                                <td><?php echo htmlspecialchars($admin['email']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>No admins found.</p>
            <?php endif; ?>

            <!-- Add Admin Form -->
            <div id="addAdminForm" style="display: none;">
                <h2>Add New Admin</h2>
                <form method="POST" action="">
                    <div class="form-control">
                        <label for="fname">First Name:</label>
                        <input type="text" id="fname" name="fname" required>
                    </div>
                    <div class="form-control">
                        <label for="lname">Last Name:</label>
                        <input type="text" id="lname" name="lname" required>
                    </div>
                    <div class="form-control">
                        <label for="email">Email:</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                    <div class="form-control">
                        <label for="password">Password:</label>
                        <input type="password" id="password" name="password" required>
                    </div>
                    <button type="submit" name="add_admin" class="save-button">Save Admin</button>
                </form>
            </div>
        </div>
    </div>
    <?php mysqli_close($conn); ?>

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

    <script>
        function showAddAdminForm() {
            document.getElementById('addAdminForm').style.display = 'block';
        }

        // Close the modal when the user clicks anywhere outside of it
        window.onclick = function(event) {
            var modal = document.getElementById('errorModal');
            if (event.target == modal) {
                modal.style.display = 'none';
            }
        }
    </script>
</body>
</html>
