<?php
session_start();

// Database connection details
$servername = "localhost";
$username = "root"; // Your database username
$password = ""; // Your database password
$dbname = "profile"; // Your database name, corrected to 'profile'

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get form data
$full_name    = $_POST['full_name'] ?? '';
$roll_number  = $_POST['roll_number'] ?? '';
$phone_number = $_POST['phone_number'] ?? '';
$mail_id      = $_POST['mail_id'] ?? '';
$password     = $_POST['password'] ?? '';
$role         = $_POST['role'] ?? 'student';
$gender       = $_POST['gender'] ?? '';
$photo_path   = null; // Initialize photo path as null

// Check if a file was uploaded and handle it
if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
    $target_dir = "uploads/";
    // Create the 'uploads' directory if it doesn't exist
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    $file_extension = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
    $new_file_name = uniqid('img_') . '.' . $file_extension;
    $target_file = $target_dir . $new_file_name;

    // Check file size and type if needed
    // Move the uploaded file
    if (move_uploaded_file($_FILES['photo']['tmp_name'], $target_file)) {
        $photo_path = $target_file;
    } else {
        echo "<script>alert('Error uploading file. Please try again.'); window.location.href='signuppage.php';</script>";
        exit();
    }
}

// Hash the password for security
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Prepare and bind SQL statement
// The SQL statement now includes 'gender' and 'photo'
$stmt = $conn->prepare("INSERT INTO signup (full_name, roll_number, phone_number, mail_id, password, role, gender, photo) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
// The bind_param function now includes 'gender' and 'photo_path'
$stmt->bind_param("ssssssss", $full_name, $roll_number, $phone_number, $mail_id, $hashed_password, $role, $gender, $photo_path);

if ($stmt->execute()) {
    echo "<script>alert('Account created successfully! You can now log in.'); window.location.href='loginpage.php';</script>";
} else {
    echo "<script>alert('Error: " . $stmt->error . "'); window.location.href='signuppage.php';</script>";
}

$stmt->close();
$conn->close();
