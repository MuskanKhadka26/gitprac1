<?php
include("dbexam.php");
$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $course = trim($_POST['course']);
    $password = $_POST['password'];

    // Check if email already exists
    $stmt = $conn->prepare("SELECT id FROM students WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        $error = "Email already exists. Please login.";
    } else {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $default_pic = "uploads/default-profile.png";

        $stmt = $conn->prepare("INSERT INTO students (full_name, email, phone, course, password, profile_pic) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $name, $email, $phone, $course, $hashed_password, $default_pic);

        if ($stmt->execute()) {
            header("Location: login.php");
            exit();
        } else {
            $error = "Registration failed. Try again.";
        }
    }
    $stmt->close();
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Signup - Student Portal</title>
  <style>
    body {
      background-color: #f8f9ff;
      font-family: Arial, sans-serif;
    }
    .signup-container {
      max-width: 450px;
      margin: 60px auto;
      padding: 30px;
      background-color: #fff;
      border-radius: 10px;
      box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
    }
    .signup-container h2 {
      text-align: center;
      margin-bottom: 25px;
      color: #6c63ff;
    }
    .signup-container input,
    .signup-container button {
      width: 100%;
      padding: 10px;
      margin: 10px 0;
      border-radius: 5px;
      border: 1px solid #ccc;
      font-size: 1rem;
    }
    .signup-container button {
      background-color: #6c63ff;
      color: #fff;
      border: none;
      cursor: pointer;
    }
    .signup-container button:hover {
      background-color: #574fd6;
    }
    .signup-container p {
      text-align: center;
      margin-top: 15px;
    }
    .error {
      color: red;
      text-align: center;
    }
  </style>
</head>
<body>
  <div class="signup-container">
    <h2>Create Account</h2>
    <form method="POST" action="">
      <input type="text" name="name" placeholder="Full Name" required />
      <input type="email" name="email" placeholder="Email" required />
      <input type="text" name="phone" placeholder="Phone Number" required />
      <input type="text" name="course" placeholder="Course" required />
      <input type="password" name="password" placeholder="Password" required />
      <button type="submit">Sign Up</button>
      <p>Already have an account? <a href="login.php">Login here</a></p>
      <?php if($error) echo "<p class='error'>$error</p>"; ?>
    </form>
  </div>
</body>
</html>
