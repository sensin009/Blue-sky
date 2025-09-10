<?php
session_start();
include '../LoginPage/connect.php'; // Update with the correct path to your database connection file

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    echo "Please log in as an admin.";
    exit;
}

// Handle delete request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_user_id'])) {
    $delete_user_id = $_POST['delete_user_id'];
    
    // Start a transaction
    mysqli_begin_transaction($conn);
    
    try {
        // Delete from book_user table
        $delete_book_user_query = "DELETE FROM book_user WHERE user_id = $delete_user_id";
        mysqli_query($conn, $delete_book_user_query);

        // Delete from users table
        $delete_user_query = "DELETE FROM users WHERE id = $delete_user_id";
        mysqli_query($conn, $delete_user_query);

        // Commit transaction
        mysqli_commit($conn);
    } catch (Exception $e) {
        // Rollback transaction in case of an error
        mysqli_rollback($conn);
        echo "<script>alert('Error deleting user and their data: " . $e->getMessage() . "');</script>";
    }
}

// Retrieve all user details from the users table
$user_query = "
    SELECT id, fname, lname, email 
    FROM users
";
$user_result = mysqli_query($conn, $user_query);

if ($user_result && mysqli_num_rows($user_result) > 0) {
    $users = mysqli_fetch_all($user_result, MYSQLI_ASSOC);
} else {
    $users = [];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Data</title>
    <link rel="stylesheet" href="Admin.css"> <!-- Link to your CSS file -->
    <style>
        .delete-button {
            padding: 5px 10px;
            background-color: #e74c3c;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
        }

        .delete-button:hover {
            background-color: #c0392b;
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>User Management</h2>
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
                <h1>All Users</h1>
            </div>
            <?php if (!empty($users)): ?>
                <table>
                    <thead>
                        <tr>
                            <th>First Name</th>
                            <th>Last Name</th>
                            <th>Email</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($user['fname']); ?></td>
                                <td><?php echo htmlspecialchars($user['lname']); ?></td>
                                <td><?php echo htmlspecialchars($user['email']); ?></td>
                                <td>
                                    <form method="POST" action="">
                                        <input type="hidden" name="delete_user_id" value="<?php echo htmlspecialchars($user['id']); ?>">
                                        <button type="submit" class="delete-button">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>No users found.</p>
            <?php endif; ?>
        </div>
    </div>
    <?php mysqli_close($conn); ?>
</body>
</html>
