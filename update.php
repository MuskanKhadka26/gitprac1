<?php
session_start();
include("dbexam.php");

// Make sure user is logged in
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

// Check if the form was submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? null;
    $full_name = $_POST['full_name'] ?? null;
    $phone = $_POST['phone'] ?? null;
    $course = $_POST['course'] ?? null;

    // Validate required fields
    if ($id && $full_name && $phone && $course) {

        // Initialize profile picture variable
        $profile_pic = null;

        // Handle image upload if a new one is provided
        if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] === 0) {
            $target_dir = "uploads/";
            if (!is_dir($target_dir)) {
                mkdir($target_dir, 0777, true); // Create uploads folder if not exists
            }

            $profile_pic = basename($_FILES["profile_pic"]["name"]);
            $target_file = $target_dir . $profile_pic;

            if (!move_uploaded_file($_FILES["profile_pic"]["tmp_name"], $target_file)) {
                echo "Error uploading profile picture.";
                exit();
            }
        }

        // Build SQL query (with or without profile_pic)
        if ($profile_pic) {
            $stmt = $conn->prepare("UPDATE students SET full_name = ?, phone = ?, course = ?, profile_pic = ? WHERE id = ?");
            $stmt->bind_param("ssssi", $full_name, $phone, $course, $profile_pic, $id);
        } else {
            $stmt = $conn->prepare("UPDATE students SET full_name = ?, phone = ?, course = ? WHERE id = ?");
            $stmt->bind_param("sssi", $full_name, $phone, $course, $id);
        }

        // Execute query
        if ($stmt->execute()) {
            header("Location: dashboarddb.php");
            exit();
        } else {
            echo "Error updating record: " . $stmt->error;
        }

        $stmt->close();
    } else {
        echo "Please fill in all required fields.";
    }
} else {
    echo "Invalid request method.";
}

$conn->close();
?>
