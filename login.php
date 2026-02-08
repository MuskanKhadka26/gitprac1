<?php
session_start();
include("dbexam.php");

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Check if user with this email exists
    $stmt = $conn->prepare("SELECT password FROM students WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows === 1) {
        $stmt->bind_result($hashed_password);
        $stmt->fetch();

        // Verify hashed password
        if (password_verify($password, $hashed_password)) {
            $_SESSION['email'] = $email;
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Invalid email or password.";
        }
    } else {
        $error = "Invalid email or password.";
    }

    $stmt->close();
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Login - Student Portal</title>
  <style>
    body {
      background-color: #eef0f8;
      font-family: Arial, sans-serif;
    }
    .login-container {
      max-width: 450px;
      margin: 60px auto;
      padding: 30px;
      background-color: #fff;
      border-radius: 10px;
      box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
    }
    .login-container h2 {
      text-align: center;
      margin-bottom: 25px;
      color: #a58be0;
    }
    .login-container input,
    .login-container button {
      width: 100%;
      padding: 10px;
      margin: 10px 0;
      border-radius: 5px;
      border: 1px solid #ccc;
      font-size: 1rem;
    }
    .login-container button {
      background-color: #f3c0ed;
      color: #fff;
      border: none;
      cursor: pointer;
    }
    .login-container button:hover {
      background-color: #e8bbec;
    }
    .login-container p {
      text-align: center;
      margin-top: 15px;
    }
    .login-container a {
      color: #6c63ff;
      text-decoration: none;
    }
    .login-container a:hover {
      text-decoration: underline;
    }
    .error {
      color: red;
      text-align: center;
      margin-top: 10px;
    }
  </style>
</head>
<body>
  <div class="login-container">
    <h2>Student Login</h2>
    <form method="POST" action="">
      <input type="email" name="email" placeholder="Email" required />
      <input type="password" name="password" placeholder="Password" required />
      <button type="submit">Login</button>
      <p>Don't have an account? <a href="signup.php">Sign up here</a></p>
      <?php if ($error) echo "<p class='error'>$error</p>"; ?>
    </form>
  </div>
</body>
</html>
