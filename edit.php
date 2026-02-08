<?php
session_start();
include("dbexam.php");

if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

$email = $_SESSION['email'];
$error = "";
$success = "";

// Fetch current data for form pre-fill
$stmt = $conn->prepare("SELECT full_name, phone, course, profile_pic FROM students WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->bind_result($full_name, $phone, $course, $profile_pic);
$stmt->fetch();
$stmt->close();

if (!$profile_pic || !file_exists($profile_pic)) {
    $profile_pic = "uploads/default-profile.png";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $updated_name = trim($_POST['full_name']);
    $updated_phone = trim($_POST['phone']);
    $updated_course = trim($_POST['course']);

    // Handle profile pic upload
    if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] === 0) {
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
        if (in_array($_FILES['profile_pic']['type'], $allowed_types)) {
            if (!is_dir("uploads")) {
                mkdir("uploads", 0755, true);
            }
            $ext = pathinfo($_FILES['profile_pic']['name'], PATHINFO_EXTENSION);
            $new_filename = "uploads/" . uniqid("profile_") . "." . $ext;

            if (move_uploaded_file($_FILES['profile_pic']['tmp_name'], $new_filename)) {
                if ($profile_pic !== "uploads/default-profile.png" && file_exists($profile_pic)) {
                    unlink($profile_pic);
                }
                $profile_pic = $new_filename;
            } else {
                $error = "Failed to upload profile picture.";
            }
        } else {
            $error = "Only JPG, PNG, GIF files allowed for profile picture.";
        }
    }

    if (!$error) {
        $stmt = $conn->prepare("UPDATE students SET full_name = ?, phone = ?, course = ?, profile_pic = ? WHERE email = ?");
        $stmt->bind_param("sssss", $updated_name, $updated_phone, $updated_course, $profile_pic, $email);
        if ($stmt->execute()) {
            $success = "Profile updated successfully!";
            // update variables to show updated data in form
            $full_name = $updated_name;
            $phone = $updated_phone;
            $course = $updated_course;
        } else {
            $error = "Failed to update profile.";
        }
        $stmt->close();
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<title>Edit Profile - Student Portal</title>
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
  .edit-container {
    background: white;
    max-width: 550px;
    width: 100%;
    padding: 30px 40px;
    border-radius: 15px;
    box-shadow: 0 8px 30px rgba(0,0,0,0.2);
    color: #333;
  }
  h1 {
    text-align: center;
    color: #5b4b9b;
    margin-bottom: 25px;
    font-weight: 700;
  }
  .profile-pic {
    width: 140px;
    height: 140px;
    border-radius: 50%;
    object-fit: cover;
    display: block;
    margin: 0 auto 25px;
    border: 4px solid #6c63ff;
    box-shadow: 0 4px 12px rgba(108, 99, 255, 0.4);
  }
  form {
    display: flex;
    flex-direction: column;
  }
  label {
    font-weight: 600;
    margin-bottom: 6px;
    color: #5a4b99;
  }
  input[type="text"],
  input[type="email"],
  input[type="file"] {
    padding: 10px 12px;
    margin-bottom: 18px;
    border-radius: 8px;
    border: 1.5px solid #bbb;
    font-size: 1rem;
    transition: border-color 0.3s ease;
  }
  input[type="text"]:focus,
  input[type="email"]:focus,
  input[type="file"]:focus {
    border-color: #6c63ff;
    outline: none;
  }
  input[readonly] {
    background-color: #f0f0ff;
    color: #999;
  }
  button {
    background-color: #6c63ff;
    color: white;
    border: none;
    border-radius: 10px;
    padding: 15px;
    font-size: 1.1rem;
    font-weight: 600;
    cursor: pointer;
    box-shadow: 0 4px 12px rgba(108, 99, 255, 0.5);
    transition: background-color 0.3s ease;
  }
  button:hover {
    background-color: #574fd6;
  }
  .message {
    text-align: center;
    font-weight: 600;
    margin-bottom: 18px;
  }
  .error {
    color:rgb(53, 19, 70);
  }
  .success {
    color:rgb(106, 176, 59);
  }
  .cancel-link {
    display: block;
    margin-top: 20px;
    text-align: center;
    font-weight: 600;
    color: #6c63ff;
    text-decoration: none;
  }
  .cancel-link:hover {
    text-decoration: underline;
  }
</style>
</head>
<body>

<div class="edit-container">
  <h1>Edit Profile</h1>

  <img src="<?php echo htmlspecialchars($profile_pic); ?>" alt="Profile Picture" class="profile-pic" />

  <?php if ($error): ?>
    <p class="message error"><?php echo $error; ?></p>
  <?php elseif ($success): ?>
    <p class="message success"><?php echo $success; ?></p>
  <?php endif; ?>

  <form action="" method="POST" enctype="multipart/form-data">
    <label for="profile_pic">Change Profile Picture</label>
    <input type="file" name="profile_pic" id="profile_pic" accept="image/*" />

    <label for="full_name">Full Name</label>
    <input
      type="text"
      id="full_name"
      name="full_name"
      value="<?php echo htmlspecialchars($full_name); ?>"
      required
    />

    <label for="email">Email (read-only)</label>
    <input
      type="email"
      id="email"
      value="<?php echo htmlspecialchars($email); ?>"
      readonly
    />

    <label for="phone">Phone Number</label>
    <input
      type="text"
      id="phone"
      name="phone"
      value="<?php echo htmlspecialchars($phone); ?>"
      required
    />

    <label for="course">Course</label>
    <input
      type="text"
      id="course"
      name="course"
      value="<?php echo htmlspecialchars($course); ?>"
      required
    />

    <button type="submit">Update Profile</button>
  </form>

  <a href="dashboard.php" class="cancel-link">Cancel and go back to Dashboard</a>
</div>

</body>
</html>
