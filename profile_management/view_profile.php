<?php
// Start the session to access user data
session_start();

// --- DATABASE CONNECTION ---
// Define your database connection credentials here
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root'); // Replace with your database username
define('DB_PASSWORD', ''); // Replace with your database password
define('DB_NAME', 'profile'); // Using a single database for all tables

// Establish a single connection to the 'profile' database
$conn = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Initialize variables for status messages
$status_message = "";
$status_type = ""; // "success" or "error"

// --- CRITICAL: GET THE USER ID DYNAMICALLY ---
// This is the most important part. You must get the user ID from your login session.
// This script assumes you have successfully logged in and stored the user's ID in a session variable,
// for example, $_SESSION['user_id'].
// If you are not using sessions, you must replace this line with the correct method to get the ID.
// For this example, we will use a hardcoded user ID for demonstration.
// YOU MUST REPLACE THIS LINE with your actual session logic!
$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 36; // Replace 36 with your actual user ID from the session!

// Let's echo the user ID for debugging purposes. You should remove this line in production.
echo "<!-- Current User ID: " . htmlspecialchars($user_id) . " -->";

// Function to safely handle file uploads
function handleFileUpload($file, $upload_dir = 'uploads/')
{
    // Check if a file was uploaded and there were no errors
    if (isset($file) && $file['error'] === UPLOAD_ERR_OK) {
        // Create a unique file name to avoid conflicts
        $file_name = uniqid('img_', true) . '.' . pathinfo($file['name'], PATHINFO_EXTENSION);
        $file_path = $upload_dir . $file_name;

        // Check file size (optional, but good practice)
        if ($file['size'] > 5000000) { // Max 5MB
            return false;
        }

        // Check if the uploads directory exists, and create it if not
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        // Move the uploaded file to the destination directory
        if (move_uploaded_file($file['tmp_name'], $file_path)) {
            return $file_path;
        }
    }
    // Return null if no file was uploaded, or if the upload failed
    return null;
}

// Process form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize and get all POST data
    $dob = isset($_POST['dob']) ? $conn->real_escape_string($_POST['dob']) : '';
    $address = isset($_POST['address']) ? $conn->real_escape_string($_POST['address']) : '';
    $blood_group = isset($_POST['blood_group']) ? $conn->real_escape_string($_POST['blood_group']) : '';
    $caste = isset($_POST['caste']) ? $conn->real_escape_string($_POST['caste']) : '';
    $place = isset($_POST['place']) ? $conn->real_escape_string($_POST['place']) : '';
    $father_name = isset($_POST['father_name']) ? $conn->real_escape_string($_POST['father_name']) : '';
    $mother_name = isset($_POST['mother_name']) ? $conn->real_escape_string($_POST['mother_name']) : '';
    $mobile_no = isset($_POST['mobile_no']) ? $conn->real_escape_string($_POST['mobile_no']) : '';
    $occupation = isset($_POST['occupation']) ? $conn->real_escape_string($_POST['occupation']) : '';
    $high_school_marks = isset($_POST['high_school_marks']) ? $conn->real_escape_string($_POST['high_school_marks']) : '';
    $intermediate_marks = isset($_POST['intermediate_marks']) ? $conn->real_escape_string($_POST['intermediate_marks']) : '';
    $hobbies = isset($_POST['hobbies']) ? $conn->real_escape_string($_POST['hobbies']) : '';
    $achievements_and_awards = isset($_POST['achievements_and_awards']) ? $conn->real_escape_string($_POST['achievements_and_awards']) : '';
    $projects_and_internships = isset($_POST['projects_and_internships']) ? $conn->real_escape_string($_POST['projects_and_internships']) : '';

    // Handle file uploads
    $aadhaar_card_url = handleFileUpload($_FILES['aadhaar_card']);
    $pan_card_url = handleFileUpload($_FILES['pan_card']);
    $profile_pic_url = handleFileUpload($_FILES['profile_pic']);

    // Flag to check for overall success
    $success = true;

    // First, update the profile picture in the `signup` table if a new one was uploaded
    if ($profile_pic_url !== null) {
        $sql_update_photo = "UPDATE signup SET photo = ? WHERE id = ?";
        $stmt_update_photo = $conn->prepare($sql_update_photo);
        if ($stmt_update_photo === false) {
            $status_message = "Error preparing photo update statement: " . $conn->error;
            $status_type = "error";
            $success = false;
        } else {
            $stmt_update_photo->bind_param("si", $profile_pic_url, $user_id);
            if (!$stmt_update_photo->execute()) {
                $status_message = "Error updating profile picture: " . $stmt_update_photo->error;
                $status_type = "error";
                $success = false;
            }
            $stmt_update_photo->close();
        }
    }

    // Now, insert or update the `student_profiles` table
    if ($success) {
        $sql = "INSERT INTO student_profiles (
                    user_id, dob, address, blood_group, caste, place, father_name,
                    mother_name, mobile_no, occupation, high_school_marks, intermediate_marks, co_curricular_activities,
                    achievements_and_awards, projects_and_internships, aadhaar_card_url, pan_card_url
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                ON DUPLICATE KEY UPDATE
                    dob = VALUES(dob), address = VALUES(address), blood_group = VALUES(blood_group), caste = VALUES(caste),
                    place = VALUES(place), father_name = VALUES(father_name), mother_name = VALUES(mother_name),
                    mobile_no = VALUES(mobile_no), occupation = VALUES(occupation), high_school_marks = VALUES(high_school_marks),
                    intermediate_marks = VALUES(intermediate_marks), co_curricular_activities = VALUES(co_curricular_activities),
                    achievements_and_awards = VALUES(achievements_and_awards), projects_and_internships = VALUES(projects_and_internships),
                    aadhaar_card_url = COALESCE(?, aadhaar_card_url),
                    pan_card_url = COALESCE(?, pan_card_url)";

        $stmt = $conn->prepare($sql);
        if ($stmt === false) {
            $status_message = "Error preparing statement: " . $conn->error;
            $status_type = "error";
            $success = false;
        } else {
            $stmt->bind_param(
                "issssssssssssssssss",
                $user_id,
                $dob,
                $address,
                $blood_group,
                $caste,
                $place,
                $father_name,
                $mother_name,
                $mobile_no,
                $occupation,
                $high_school_marks,
                $intermediate_marks,
                $hobbies,
                $achievements_and_awards,
                $projects_and_internships,
                $aadhaar_card_url,
                $pan_card_url,
                $aadhaar_card_url,
                $pan_card_url
            );

            if ($stmt->execute()) {
                $status_message = "Profile saved successfully!";
                $status_type = "success";
            } else {
                $status_message = "Error saving profile: " . $stmt->error;
                $status_type = "error";
                $success = false;
            }

            $stmt->close();
        }
    }
}

// --- DATA FETCHING ---
// Fetch existing data for display using the single connection
$signup_data = [];
$student_assignment_data = [];
$student_profiles_data = [];

// Fetch from `signup` table
$sql_signup = "SELECT * FROM signup WHERE id = ?";
$stmt_signup = $conn->prepare($sql_signup);
$stmt_signup->bind_param("i", $user_id);
$stmt_signup->execute();
$result_signup = $stmt_signup->get_result();
$signup_data = $result_signup->fetch_assoc() ?: [];
$stmt_signup->close();

// Fetch from `student_assignment` table
$sql_assign = "SELECT * FROM student_assignment WHERE signup_id = ?";
$stmt_assign = $conn->prepare($sql_assign);
$stmt_assign->bind_param("i", $user_id);
$stmt_assign->execute();
$result_assign = $stmt_assign->get_result();
$student_assignment_data = $result_assign->fetch_assoc() ?: [];
$stmt_assign->close();

// Fetch from `student_profiles` to pre-fill the form
$sql_profile = "SELECT * FROM student_profiles WHERE user_id = ?";
$stmt_profile = $conn->prepare($sql_profile);
$stmt_profile->bind_param("i", $user_id);
$stmt_profile->execute();
$result_profile = $stmt_profile->get_result();
$student_profiles_data = $result_profile->fetch_assoc() ?: [];
$stmt_profile->close();

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile</title>
    <!-- Inter font from Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700&display=swap" rel="stylesheet">
    <!-- Font Awesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #1A4642, #44806A);
            margin: 0;
            padding: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            color: #E2E8F0;
            /* Lighter text color for better contrast */
        }

        .card {
            background: rgba(255, 255, 255, 0.2);
            border-radius: 20px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.35);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.18);
        }

        .profile-pic {
            width: 150px;
            height: 150px;
            object-fit: cover;
            border-radius: 50%;
            border: 4px solid rgba(255, 255, 255, 0.5);
        }

        h1,
        h2,
        h3 {
            color: #E2E8F0;
        }

        input,
        textarea,
        select {
            background-color: rgba(255, 255, 255, 0.1);
            border-color: rgba(255, 255, 255, 0.3);
            color: #E2E8F0;
        }

        input:focus,
        textarea:focus,
        select:focus {
            border-color: #A5B4FC;
            box-shadow: 0 0 0 2px rgba(165, 180, 252, 0.5);
        }
    </style>
</head>

<body class="p-4 md:p-8">
    <div class="max-w-6xl mx-auto rounded-xl card overflow-hidden p-8">
        <h1 class="text-3xl font-bold text-center mb-6">Update Your Profile</h1>

        <!-- Status Message Display -->
        <?php if (!empty($status_message)): ?>
            <div class="p-4 mb-4 rounded-lg <?php echo $status_type == 'success' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'; ?>">
                <?php echo htmlspecialchars($status_message); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="" enctype="multipart/form-data">

            <!-- Profile Picture Section -->
            <div class="flex flex-col items-center justify-center space-y-4 mb-8">
                <div class="w-40 h-40 rounded-full bg-gray-200 flex items-center justify-center overflow-hidden border-4 border-gray-300">
                    <?php
                    // Fetch from signup table's 'photo' column
                    $profile_pic_src = !empty($signup_data['photo'])
                        ? htmlspecialchars($signup_data['photo'])
                        : 'https://placehold.co/150x150/8a8a8a/ffffff?text=No+Photo';
                    ?>
                    <img src="<?php echo $profile_pic_src; ?>" alt="Profile Picture" class="profile-pic">
                </div>

                <!-- Hidden file input and clickable label with icon -->
                <input type="file" id="profile_pic" name="profile_pic" class="hidden">
                <label for="profile_pic" class="cursor-pointer flex items-center space-x-2 hover:text-gray-300 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-camera">
                        <path d="M14.5 4h-5L7 7H4a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-3z" />
                        <circle cx="12" cy="13" r="3" />
                    </svg>
                    <span class="font-medium">Change Profile Picture</span>
                </label>
            </div>

            <!-- Personal & Academic Details Section (Read-only) -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
                <!-- Personal Information -->
                <div>
                    <h2 class="text-2xl font-semibold mb-4">Personal Information</h2>
                    <div class="space-y-4">
                        <?php
                        $fields = [
                            'Full Name' => 'full_name',
                            'Phone Number' => 'phone_number',
                            'Mail Id' => 'mail_id',
                            'Gender' => 'gender'
                        ];
                        foreach ($fields as $label => $key):
                        ?>
                            <div class="flex items-center space-x-2">
                                <span class="font-medium w-36"><?php echo $label; ?>:</span>
                                <span><?php echo htmlspecialchars($signup_data[$key] ?? 'N/A'); ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Academic Details -->
                <div>
                    <h2 class="text-2xl font-semibold mb-4">Academic Details</h2>
                    <div class="space-y-4">
                        <!-- Corrected Roll Number Fetch -->
                        <div class="flex items-center space-x-2">
                            <span class="font-medium w-36">Roll Number:</span>
                            <span><?php echo htmlspecialchars($signup_data['roll_number'] ?? 'N/A'); ?></span>
                        </div>
                        <?php
                        $fields = [
                            'Branch' => 'branch',
                            'Semester' => 'semester',
                            'Section' => 'section',
                            'Year' => 'year'
                        ];
                        foreach ($fields as $label => $key):
                        ?>
                            <div class="flex items-center space-x-2">
                                <span class="font-medium w-36"><?php echo $label; ?>:</span>
                                <span><?php echo htmlspecialchars($student_assignment_data[$key] ?? 'N/A'); ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <hr class="border-t border-gray-400 my-8">

            <!-- Other Details Section (Form Inputs) -->
            <h2 class="text-2xl font-semibold mb-4">Complete Your Profile Details</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
                <!-- Date of Birth -->
                <div>
                    <label for="dob" class="block font-medium mb-1">Date of Birth</label>
                    <input type="date" id="dob" name="dob" value="<?php echo htmlspecialchars($student_profiles_data['dob'] ?? ''); ?>" class="w-full p-2 border rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
                <!-- Address -->
                <div class="md:col-span-2">
                    <label for="address" class="block font-medium mb-1">Address</label>
                    <textarea id="address" name="address" rows="3" class="w-full p-2 border rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500"><?php echo htmlspecialchars($student_profiles_data['address'] ?? ''); ?></textarea>
                </div>
                <!-- Blood Group -->
                <div>
                    <label for="blood_group" class="block font-medium mb-1">Blood Group</label>
                    <input type="text" id="blood_group" name="blood_group" value="<?php echo htmlspecialchars($student_profiles_data['blood_group'] ?? ''); ?>" class="w-full p-2 border rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
                <!-- Caste (Dropdown) -->
                <div>
                    <label for="caste" class="block font-medium mb-1">Caste</label>
                    <select id="caste" name="caste" class="w-full p-2 border rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Select Caste</option>
                        <option value="OC" <?php echo ($student_profiles_data['caste'] ?? '') == 'OC' ? 'selected' : ''; ?>>OC</option>
                        <option value="BC" <?php echo ($student_profiles_data['caste'] ?? '') == 'BC' ? 'selected' : ''; ?>>BC</option>
                        <option value="SC" <?php echo ($student_profiles_data['caste'] ?? '') == 'SC' ? 'selected' : ''; ?>>SC</option>
                        <option value="ST" <?php echo ($student_profiles_data['caste'] ?? '') == 'ST' ? 'selected' : ''; ?>>ST</option>
                    </select>
                </div>
                <!-- Place (Dropdown) -->
                <div>
                    <label for="place" class="block font-medium mb-1">Place</label>
                    <select id="place" name="place" class="w-full p-2 border rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Select Place</option>
                        <option value="Nagari" <?php echo ($student_profiles_data['place'] ?? '') == 'Nagari' ? 'selected' : ''; ?>>Nagari</option>
                        <option value="puttur" <?php echo ($student_profiles_data['place'] ?? '') == 'puttur' ? 'selected' : ''; ?>>puttur</option>
                        <option value="kadapa" <?php echo ($student_profiles_data['place'] ?? '') == 'kadapa' ? 'selected' : ''; ?>>kadapa</option>
                        <option value="Tirupati" <?php echo ($student_profiles_data['place'] ?? '') == 'Tirupati' ? 'selected' : ''; ?>>Tirupati</option>
                    </select>
                </div>
                <!-- Father's Name -->
                <div>
                    <label for="father_name" class="block font-medium mb-1">Father's Name</label>
                    <input type="text" id="father_name" name="father_name" value="<?php echo htmlspecialchars($student_profiles_data['father_name'] ?? ''); ?>" class="w-full p-2 border rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
                <!-- Mother's Name -->
                <div>
                    <label for="mother_name" class="block font-medium mb-1">Mother's Name</label>
                    <input type="text" id="mother_name" name="mother_name" value="<?php echo htmlspecialchars($student_profiles_data['mother_name'] ?? ''); ?>" class="w-full p-2 border rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
                <!-- Mobile No -->
                <div>
                    <label for="mobile_no" class="block font-medium mb-1">Mobile No</label>
                    <input type="text" id="mobile_no" name="mobile_no" value="<?php echo htmlspecialchars($student_profiles_data['mobile_no'] ?? ''); ?>" class="w-full p-2 border rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
                <!-- Occupation -->
                <div>
                    <label for="occupation" class="block font-medium mb-1">Occupation</label>
                    <input type="text" id="occupation" name="occupation" value="<?php echo htmlspecialchars($student_profiles_data['occupation'] ?? ''); ?>" class="w-full p-2 border rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
                <!-- SSC Marks -->
                <div>
                    <label for="ssc_marks" class="block font-medium mb-1">SSC Marks</label>
                    <input type="text" id="ssc_marks" name="high_school_marks" value="<?php echo htmlspecialchars($student_profiles_data['high_school_marks'] ?? ''); ?>" class="w-full p-2 border rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
                <!-- Intermediate Marks -->
                <div>
                    <label for="intermediate_marks" class="block font-medium mb-1">Intermediate Marks</label>
                    <input type="text" id="intermediate_marks" name="intermediate_marks" value="<?php echo htmlspecialchars($student_profiles_data['intermediate_marks'] ?? ''); ?>" class="w-full p-2 border rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
            </div>

            <!-- Textareas Section -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <!-- Hobbies -->
                <div>
                    <label for="hobbies" class="block font-medium mb-1">Hobbies</label>
                    <textarea id="hobbies" name="hobbies" rows="3" class="w-full p-2 border rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500"><?php echo htmlspecialchars($student_profiles_data['co_curricular_activities'] ?? ''); ?></textarea>
                </div>
                <!-- Achievements and Awards -->
                <div>
                    <label for="achievements_and_awards" class="block font-medium mb-1">Achievements and Awards</label>
                    <textarea id="achievements_and_awards" name="achievements_and_awards" rows="3" class="w-full p-2 border rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500"><?php echo htmlspecialchars($student_profiles_data['achievements_and_awards'] ?? ''); ?></textarea>
                </div>
                <!-- Projects and Internships -->
                <div class="md:col-span-2">
                    <label for="projects_and_internships" class="block font-medium mb-1">Projects and Internships</label>
                    <textarea id="projects_and_internships" name="projects_and_internships" rows="3" class="w-full p-2 border rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500"><?php echo htmlspecialchars($student_profiles_data['projects_and_internships'] ?? ''); ?></textarea>
                </div>
            </div>

            <!-- Document Uploads -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <!-- Aadhaar Card -->
                <div>
                    <label for="aadhaar_card" class="block font-medium mb-1">Aadhaar Card Document</label>
                    <input type="file" id="aadhaar_card" name="aadhaar_card" class="w-full p-2 border rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <?php if (!empty($student_profiles_data['aadhaar_card_url'])): ?>
                        <p class="mt-2 text-sm">Current file: <a href="<?php echo htmlspecialchars($student_profiles_data['aadhaar_card_url']); ?>" target="_blank" class="text-blue-300 hover:underline">View Document</a></p>
                    <?php endif; ?>
                </div>
                <!-- PAN Card -->
                <div>
                    <label for="pan_card" class="block font-medium mb-1">PAN Card Document</label>
                    <input type="file" id="pan_card" name="pan_card" class="w-full p-2 border rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <?php if (!empty($student_profiles_data['pan_card_url'])): ?>
                        <p class="mt-2 text-sm">Current file: <a href="<?php echo htmlspecialchars($student_profiles_data['pan_card_url']); ?>" target="_blank" class="text-blue-300 hover:underline">View Document</a></p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex justify-center">
                <button type="submit" class="w-full sm:w-auto px-6 py-3 bg-indigo-600 text-white font-semibold rounded-lg shadow-md hover:bg-indigo-700 transition duration-300 ease-in-out focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-opacity-50">
                    Save Profile
                </button>
            </div>
        </form>
    </div>
</body>

</html>