<?php
session_start();

// Redirect to login page if the user is not logged in
if (!isset($_SESSION['student_roll'])) {
    header("Location: loginpage.php");
    exit();
}

// Handle logout action
if (isset($_GET['logout'])) {
    // Unset all session variables
    $_SESSION = array();
    // Destroy the session
    session_destroy();
    // Redirect to login page
    header("Location: loginpage.php");
    exit();
}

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

// Fetch user data from the database based on the roll number from the session
$stmt = $conn->prepare("SELECT full_name, roll_number, mail_id, role, photo FROM signup WHERE roll_number = ?");
$stmt->bind_param("s", $_SESSION['student_roll']);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

// Close the statement and connection
$stmt->close();
$conn->close();

// Set default values if user data is not found (for safety)
$full_name = htmlspecialchars($user['full_name'] ?? 'N/A');
$roll_number = htmlspecialchars($user['roll_number'] ?? 'N/A');
$mail_id = htmlspecialchars($user['mail_id'] ?? 'N/A');
$role = htmlspecialchars($user['role'] ?? 'N/A');
$photo_url = htmlspecialchars($user['photo'] ?? 'https://placehold.co/150x150/5a55ae/white?text=No+Photo');
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css">
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #3f51b5, #5a55ae);
            margin: 0;
            padding: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .dashboard-container {
            width: 90%;
            max-width: 800px;
            background: rgba(255, 255, 255, 0.08);
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.35);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: white;
            text-align: center;
        }

        .profile-pic {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid rgba(255, 255, 255, 0.5);
            margin: 0 auto 20px;
        }

        h2 {
            font-size: 2.5rem;
            font-weight: 600;
            margin-bottom: 10px;
        }

        p {
            font-size: 1.2rem;
            margin-bottom: 5px;
            color: #E0E0E0;
        }

        .actions {
            margin-top: 30px;
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .action-button {
            display: inline-block;
            padding: 15px 30px;
            border-radius: 10px;
            text-decoration: none;
            color: white;
            font-weight: 600;
            font-size: 1.1rem;
            transition: all 0.3s ease;
        }

        .logout-button {
            background: #FF5252;
        }

        .logout-button:hover {
            background: #FF7043;
        }

        .profile-button {
            background: #4A90E2;
        }

        .profile-button:hover {
            background: #5D9CEC;
        }
    </style>
</head>

<body>
    <div class="dashboard-container">
        <?php if ($user): ?>
            <img src="<?php echo $photo_url; ?>" alt="Profile Photo" class="profile-pic">
            <h2>Welcome, <?php echo $full_name; ?>!</h2>
            <p>Roll Number: <?php echo $roll_number; ?></p>
            <p>Email: <?php echo $mail_id; ?></p>
            <p>Role: <?php echo ucfirst($role); ?></p>

            <div class="actions">
                <a href="view_profile.php" class="action-button profile-button">
                    <i class="fas fa-user-circle"></i> View/Edit Profile
                </a>
                <a href="?logout=true" class="action-button logout-button">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        <?php else: ?>
            <p>User data not found. Please try logging in again.</p>
        <?php endif; ?>
    </div>
</body>

</html>