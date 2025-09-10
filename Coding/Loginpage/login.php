<?php
include 'connect.php';
session_start();

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $hashedPassword = md5($password);

    // Prepare the SQL query for users table
    $user_sql = "SELECT * FROM users WHERE email='$email' AND password='$hashedPassword'";
    $user_result = $conn->query($user_sql);

    // Prepare the SQL query for admin table
    $admin_sql = "SELECT * FROM admin WHERE email='$email' AND password='$hashedPassword'";
    $admin_result = $conn->query($admin_sql);

    if ($user_result === false || $admin_result === false) {
        echo "SQL Error: " . $conn->error;
    } elseif ($user_result->num_rows > 0) {
        $row = $user_result->fetch_assoc();
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['email'] = $row['email'];
        $_SESSION['fname'] = $row['fname'];
        $_SESSION['lname'] = $row['lname'];

        header("Location: ../MainPage/Home.php");
        exit();
    } elseif ($admin_result->num_rows > 0) {
        $row = $admin_result->fetch_assoc();
        $_SESSION['admin_id'] = $row['id'];
        $_SESSION['email'] = $row['email'];
        $_SESSION['fname'] = $row['fname'];
        $_SESSION['lname'] = $row['lname'];
        $_SESSION['role'] = $row['role'];

        header("Location: ../AdminPage/AdminPage.php");
        exit();
    } else {
        echo "<script>alert('Incorrect Email or Password');window.location.href = 'login.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Form || Blue Sky</title>
  <link rel="stylesheet" href="login.css">
</head>
<body>
  <div class="wrapper">
    <form action="" method="POST">
      <h2>Login</h2>
      <!-- Display login error if there is one -->
      <?php if (!empty($login_error)): ?>
        <div style="color:red;"><?php echo htmlspecialchars($login_error, ENT_QUOTES, 'UTF-8'); ?></div>
      <?php endif; ?>
      <div class="input-field">
        <input type="email" name="email" class="email" id="email" required>
        <label for="email">Enter your email</label>
      </div>
      <div class="input-field">
        <input type="password" name="password" class="password" id="password" required>
        <label for="password">Enter your password</label>
      </div>
      <div class="forget">
        <label for="remember">
          <!-- <input type="checkbox" id="remember">
          <p>Remember me</p>
        </label>
        <a href="#">Forgot password?</a>
      </div> -->
      <button type="submit" value="login" name="login">Log In</button><br>
      <div class="register">
        <p>Don't have an account? <a href="register.php">Register</a></p>
      </div>
    </form>
  </div>
</body>
</html>
