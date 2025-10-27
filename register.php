<?php
include('db.php');
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $username = isset($_POST['username']) ? trim($_POST['username']) : '';
  $email = isset($_POST['email']) ? trim($_POST['email']) : '';
  $password = isset($_POST['password']) ? $_POST['password'] : '';

  // Basic validation
  if ($username === '' || $email === '' || $password === '') {
    $error = "Please fill in all fields.";
  } else {
    try {
      // Check if username already exists
      $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
      $stmt->bind_param("s", $username);
      $stmt->execute();
      $stmt->store_result();
      if ($stmt->num_rows > 0) {
        $error = "Username already exists! Please choose a different username.";
      }
      $stmt->close();

      // Check if email already exists (only if username was OK)
      if (!isset($error)) {
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
          $error = "Email already exists! Please use a different email.";
        }
        $stmt->close();
      }

      // Insert new user when there are no errors
      if (!isset($error)) {
        // NOTE: per request, store the password as provided (plain text). This is insecure
        // and not recommended for production. Consider switching to password_hash() later.
        $created_at = date("Y-m-d H:i:s");
        $stmt = $conn->prepare("INSERT INTO users (username, email, password, created_at) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $username, $email, $password, $created_at);
        if ($stmt->execute()) {
          $success = "Registration successful! You can now log in.";
          // Optional: redirect to login page after 3 seconds
          // header("refresh:3;url=login.php");
        } else {
          $error = "Registration failed. Please try again.";
        }
        $stmt->close();
      }
    } catch (mysqli_sql_exception $e) {
      // A friendly message for users; detailed error may be logged in a real app.
      $error = "Registration failed. Please try again.";
    }
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Register</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="register.css">
</head>
<body>
  <div class="form-container">
    <h2>Join Our Blog</h2>
    <?php if(isset($error)) echo "<div class='error-message'>$error</div>"; ?>
    <?php if(isset($success)) echo "<div class='success-message'>$success</div>"; ?>
    <form method="POST">
      <input type="text" name="username" placeholder="Choose a username" required>
      <input type="email" name="email" placeholder="Enter your email" required>
      <input type="password" name="password" placeholder="Create a password" required>
      <button type="submit">Create Account</button>
    </form>
    <p>Already have an account? <a href="login.php">Sign in here</a></p>
  </div>
</body>
</html>