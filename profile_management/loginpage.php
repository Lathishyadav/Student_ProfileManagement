<?php
// loginpage.php - A self-contained login page with form and processing logic.
session_start();
require 'config.php';

// Check if a login form has been submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $login_input = $_POST['login_input'] ?? '';
  $password = $_POST['password'] ?? '';

  if (empty($login_input) || empty($password)) {
    header('Location: loginpage.php?error=fields_required');
    exit;
  }

  try {
    // The query is updated to match your 'signup' table columns
    $stmt = $conn->prepare("SELECT id, full_name, password, role FROM signup WHERE mail_id = ? OR phone_number = ? OR full_name = ?");
    $stmt->bind_param("sss", $login_input, $login_input, $login_input);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();

    // Check if the user was found and the password is correct
    // Your password field is named 'password' and is already a hash, so we use password_verify
    if ($user && password_verify($password, $user['password'])) {
      // Successful login: set session variables and redirect
      $_SESSION['user_id'] = $user['id'];
      $_SESSION['user_full_name'] = $user['full_name'];
      $_SESSION['user_role'] = $user['role'];

      // Redirect to the profile page
      header('Location: view_profile.php');
      exit;
    } else {
      // Invalid credentials
      header('Location: loginpage.php?error=invalid_credentials');
      exit;
    }
  } catch (\Exception $e) {
    // Log the error for debugging in a real application
    header('Location: loginpage.php?error=database_error');
    exit;
  }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Login</title>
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

    .box {
      width: 400px;
      background: rgba(255, 255, 255, 0.08);
      border-radius: 20px;
      padding: 30px;
      box-shadow: 0 8px 32px rgba(0, 0, 0, 0.35);
      backdrop-filter: blur(20px);
      -webkit-backdrop-filter: blur(20px);
      border: 1px solid rgba(255, 255, 255, 0.2);
      overflow: hidden;
      animation: fadeIn 0.6s ease-in-out;
      transition: transform 0.4s ease, width 0.5s ease;
      transform: scale(1);
    }

    .box:hover {
      transform: scale(1.05);
    }

    h2 {
      text-align: center;
      color: #ffffff;
      margin-bottom: 25px;
      text-shadow: 0 0 5px rgba(255, 255, 255, 0.2);
    }

    label {
      display: block;
      margin-bottom: 6px;
      color: #e0e0e0;
      font-size: 14px;
    }

    input[type="text"],
    input[type="password"] {
      width: 100%;
      padding: 12px;
      margin-bottom: 16px;
      border-radius: 12px;
      border: 1px solid rgba(255, 255, 255, 0.3);
      background: rgba(255, 255, 255, 0.12);
      color: #fff;
      font-size: 14px;
      outline: none;
    }

    input::placeholder {
      color: rgba(255, 255, 255, 0.6);
    }

    input:focus {
      border-color: #90caf9;
      background: rgba(255, 255, 255, 0.15);
    }

    input[type="submit"] {
      width: 100%;
      background: rgba(255, 255, 255, 0.2);
      color: #fff;
      padding: 12px;
      border: none;
      border-radius: 12px;
      cursor: pointer;
      font-weight: bold;
      transition: background 0.3s ease;
    }

    input[type="submit"]:hover {
      background: rgba(255, 255, 255, 0.3);
    }

    #error-message {
      color: #ffb3b3;
      background: rgba(255, 0, 0, 0.1);
      border: 1px solid rgba(255, 255, 255, 0.3);
      padding: 10px;
      border-radius: 8px;
      text-align: center;
      margin-bottom: 16px;
      font-size: 14px;
      display: none;
    }

    p {
      color: #e0e0e0;
      text-align: center;
      margin-top: 15px;
      font-size: 14px;
    }

    a {
      color: #c4e4ff;
      text-decoration: none;
    }

    a:hover {
      text-decoration: underline;
    }
  </style>
</head>

<body>
  <div class="box">
    <h2>Login</h2>
    <form action="loginpage.php" method="post" id="loginForm">
      <div id="error-message"></div>
      <div class="form-group">
        <label>Phone / Email / Full Name</label>
        <input type="text" id="login_input" name="login_input" placeholder="Enter Phone, Email or Full Name" />
      </div>

      <div class="form-group">
        <label>Password</label>
        <input type="password" id="password" name="password" placeholder="Enter Your Password" />
      </div>

      <input type="submit" value="Login" />
    </form>

    <p>Don't have an account? <a href="signuppage.php">Signup here</a></p>
  </div>
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const urlParams = new URLSearchParams(window.location.search);
      const error = urlParams.get('error');
      const errorDiv = document.getElementById("error-message");

      if (error) {
        let message = '';
        switch (error) {
          case 'fields_required':
            message = '⚠ Please fill in all fields.';
            break;
          case 'invalid_credentials':
            message = '⚠ Invalid email or password.';
            break;
          case 'database_error':
            message = '⚠ A database error occurred. Please try again later.';
            break;
          default:
            message = '⚠ An unknown error occurred.';
        }
        errorDiv.textContent = message;
        errorDiv.style.display = 'block';
      }
    });
  </script>
</body>

</html>