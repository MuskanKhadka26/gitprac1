<?php
session_start();
include("dbexam.php");

if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

$email = $_SESSION['email'];

// Fetch user data
$stmt = $conn->prepare("SELECT full_name, phone, course, profile_pic FROM students WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->bind_result($full_name, $phone, $course, $profile_pic);
$stmt->fetch();
$stmt->close();

$conn->close();

if (!$profile_pic || !file_exists($profile_pic)) {
    $profile_pic = "uploads/default-profile.png";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<title>Dashboard - Student Profile</title>
<style>
  body {
    background: linear-gradient(135deg, #667eea, #764ba2);
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    min-height: 100vh;
    margin: 0;
    padding: 0;
    display: flex;
    justify-content: center;
    align-items: center;
  }
  .dashboard-container {
    background: white;
    max-width: 500px;
    width: 100%;
    padding: 30px 40px;
    border-radius: 15px;
    box-shadow: 0 8px 30px rgba(0,0,0,0.2);
    color: #333;
    text-align: center;
  }
  h1 {
    color: #5b4b9b;
    margin-bottom: 25px;
    font-weight: 700;
  }
  .profile-pic {
    width: 140px;
    height: 140px;
    border-radius: 50%;
    object-fit: cover;
    margin: 0 auto 25px;
    border: 4px solid #6c63ff;
    box-shadow: 0 4px 12px rgba(108, 99, 255, 0.4);
  }
  .info-label {
    font-weight: 600;
    color: #5a4b99;
    margin-top: 15px;
  }
  .info-value {
    font-size: 1.1rem;
    color: #222;
    margin-bottom: 10px;
  }
  .edit-btn {
    margin-top: 30px;
    display: inline-block;
    background-color: #6c63ff;
    color: white;
    padding: 12px 30px;
    border-radius: 10px;
    font-weight: 600;
    text-decoration: none;
    transition: background-color 0.3s ease;
  }
  .edit-btn:hover {
    background-color: #574fd6;
  }
  .logout-link {
    display: block;
    margin-top: 20px;
    font-weight: 600;
    color: #6c63ff;
    text-decoration: none;
  }
  .logout-link:hover {
    text-decoration: underline;
  }
</style>
</head>
<body>

<div class="dashboard-container">
  <h1>Your Profile</h1>

  <img src="<?php echo htmlspecialchars($profile_pic); ?>" alt="Profile Picture" class="profile-pic" />

  <div class="info-label">Full Name</div>
  <div class="info-value"><?php echo htmlspecialchars($full_name); ?></div>

  <div class="info-label">Email</div>
  <div class="info-value"><?php echo htmlspecialchars($email); ?></div>

  <div class="info-label">Phone Number</div>
  <div class="info-value"><?php echo htmlspecialchars($phone); ?></div>

  <div class="info-label">Course</div>
  <div class="info-value"><?php echo htmlspecialchars($course); ?></div>

  <a href="edit_profile.php" class="edit-btn">Edit Profile</a>
  <a href="logout.php" class="logout-link">Logout</a>
</div>

</body>
</html>
