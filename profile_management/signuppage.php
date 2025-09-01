<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Sign Up</title>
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
            width: 450px;
            background: rgba(255, 255, 255, 0.08);
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.35);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: white;
        }

        h2 {
            margin: 0 0 20px 0;
            padding: 0;
            text-align: center;
            font-weight: 500;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #E0E0E0;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 12px 15px;
            background: rgba(255, 255, 255, 0.15);
            border: none;
            border-radius: 10px;
            color: white;
            font-size: 16px;
            transition: all 0.3s ease;
            outline: none;
        }

        .form-group input::placeholder {
            color: rgba(255, 255, 255, 0.6);
        }

        /* Consistent styling for the file input button */
        .form-group input[type="file"]::file-selector-button {
            background: rgba(255, 255, 255, 0.15);
            color: white;
            padding: 8px 12px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .form-group input[type="file"]::file-selector-button:hover {
            background: rgba(255, 255, 255, 0.25);
        }

        .form-group input:focus,
        .form-group select:focus {
            background: rgba(255, 255, 255, 0.25);
        }

        input[type="submit"] {
            width: 100%;
            padding: 12px;
            background: #4A90E2;
            border: none;
            border-radius: 10px;
            color: white;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s ease;
            margin-top: 10px;
        }

        input[type="submit"]:hover {
            background: #5D9CEC;
        }

        .login-link {
            text-align: center;
            margin-top: 20px;
            font-size: 14px;
        }

        .login-link a {
            color: #92B4F4;
            text-decoration: none;
            font-weight: 600;
        }

        .login-link a:hover {
            text-decoration: underline;
        }

        .error-message {
            color: #FFCDD2;
            background-color: #C62828;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 15px;
            display: none;
            text-align: center;
            font-size: 14px;
        }
    </style>
</head>

<body>
    <div class="box">
        <h2>Sign Up</h2>
        <div id="error-message" class="error-message"></div>
        <form id="signupForm" action="signup_action.php" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" id="full_name" name="full_name" placeholder="Enter Your Full Name" required />
            </div>
            <div class="form-group">
                <label>Roll Number</label>
                <input type="text" id="roll_number" name="roll_number" placeholder="Enter Your Roll Number" required />
            </div>
            <div class="form-group">
                <label>Phone Number</label>
                <input type="tel" id="phone_number" name="phone_number" placeholder="Enter Your Phone Number" required />
            </div>
            <div class="form-group">
                <label>Email ID</label>
                <input type="email" id="mail_id" name="mail_id" placeholder="Enter Your Email" required />
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" id="password" name="password" placeholder="Create a Password" required />
            </div>
            <div class="form-group">
                <label>Role</label>
                <select id="role" name="role" required>
                    <option value="student">Student</option>
                    <option value="faculty">Faculty</option>
                    <option value="hod">HOD</option>
                </select>
            </div>
            <div class="form-group">
                <label>Gender</label>
                <select id="gender" name="gender">
                    <option value="male">Male</option>
                    <option value="female">Female</option>
                    <option value="other">Other</option>
                </select>
            </div>
            <div class="form-group">
                <label>Profile Photo</label>
                <input type="file" id="photo" name="photo" accept="image/*" />
            </div>
            <input type="submit" value="Sign Up" />
        </form>
        <p class="login-link">Already have an account? <a href="loginpage.php">Login here</a></p>
    </div>
</body>

</html>