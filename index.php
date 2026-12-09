<?php
/**
 * Student Registration Form
 * Handles form display and registration processing
 */

// Initialize variables
$message = '';
$message_type = '';
$name = $email = $mobile = $gender = $course = '';

// Include database connection
require_once 'db.php';

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Get and sanitize form inputs
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $mobile = isset($_POST['mobile']) ? trim($_POST['mobile']) : '';
    $gender = isset($_POST['gender']) ? trim($_POST['gender']) : '';
    $course = isset($_POST['course']) ? trim($_POST['course']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    $confirm_password = isset($_POST['confirm_password']) ? $_POST['confirm_password'] : '';

    // Validation
    $errors = [];

    // Validate name
    if (empty($name)) {
        $errors[] = "Student name is required.";
    } elseif (strlen($name) < 3) {
        $errors[] = "Student name must be at least 3 characters long.";
    } elseif (!preg_match("/^[a-zA-Z\s]+$/", $name)) {
        $errors[] = "Student name can only contain letters and spaces.";
    }

    // Validate email
    if (empty($email)) {
        $errors[] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    }

    // Validate mobile
    if (empty($mobile)) {
        $errors[] = "Mobile number is required.";
    } elseif (!preg_match("/^[0-9]{10}$/", $mobile)) {
        $errors[] = "Mobile number must be exactly 10 digits.";
    }

    // Validate gender
    if (empty($gender)) {
        $errors[] = "Gender is required.";
    }

    // Validate course
    if (empty($course)) {
        $errors[] = "Course is required.";
    }

    // Validate password
    if (empty($password)) {
        $errors[] = "Password is required.";
    } elseif (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters long.";
    }

    // Validate confirm password
    if (empty($confirm_password)) {
        $errors[] = "Please confirm your password.";
    } elseif ($password !== $confirm_password) {
        $errors[] = "Passwords do not match.";
    }

    // If no validation errors, proceed with database insertion
    if (empty($errors)) {
        
        // Check if email already exists
        $check_email_query = $conn->prepare("SELECT id FROM students WHERE email = ?");
        $check_email_query->bind_param("s", $email);
        $check_email_query->execute();
        $check_email_result = $check_email_query->get_result();

        if ($check_email_result->num_rows > 0) {
            $message = "This email is already registered. Please use a different email or login.";
            $message_type = 'error';
        } else {
            
            // Hash the password
            $hashed_password = password_hash($password, PASSWORD_BCRYPT);

            // Prepare and execute insert query
            $insert_query = $conn->prepare("INSERT INTO students (name, email, mobile, gender, course, password) VALUES (?, ?, ?, ?, ?, ?)");
            
            if ($insert_query === false) {
                $message = "Database error: " . $conn->error;
                $message_type = 'error';
            } else {
                $insert_query->bind_param("ssssss", $name, $email, $mobile, $gender, $course, $hashed_password);

                if ($insert_query->execute()) {
                    $message = "✓ Registration successful! Welcome, " . htmlspecialchars($name) . "! You can now login.";
                    $message_type = 'success';
                    // Clear form fields after successful registration
                    $name = $email = $mobile = $gender = $course = '';
                } else {
                    $message = "Registration failed: " . $insert_query->error;
                    $message_type = 'error';
                }

                $insert_query->close();
            }
        }

        $check_email_query->close();
    } else {
        // Display validation errors
        $message = "Please fix the following errors:\n" . implode("\n", $errors);
        $message_type = 'error';
    }
}

// Close database connection when done with processing
// $conn->close(); // Don't close yet - kept open if needed

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="form-wrapper">
            <div class="form-header">
                <h1>Student Registration</h1>
                <p>Fill in the form below to register for your course</p>
            </div>

            <?php if (!empty($message)): ?>
                <div class="message <?php echo $message_type; ?>">
                    <?php 
                    if ($message_type === 'error' && strpos($message, 'Please fix') === 0) {
                        echo nl2br(htmlspecialchars($message));
                    } else {
                        echo htmlspecialchars($message);
                    }
                    ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="index.php" id="registrationForm" novalidate>
                
                <!-- Full Name -->
                <div class="form-group">
                    <label for="name">Full Name <span class="required">*</span></label>
                    <input 
                        type="text" 
                        id="name" 
                        name="name" 
                        value="<?php echo htmlspecialchars($name); ?>" 
                        placeholder="Enter your full name"
                        required
                    >
                    <small>Letters and spaces only, minimum 3 characters</small>
                </div>

                <!-- Email -->
                <div class="form-group">
                    <label for="email">Email Address <span class="required">*</span></label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        value="<?php echo htmlspecialchars($email); ?>" 
                        placeholder="Enter your email"
                        required
                    >
                    <small>Must be a valid email address</small>
                </div>

                <!-- Mobile Number -->
                <div class="form-group">
                    <label for="mobile">Mobile Number <span class="required">*</span></label>
                    <input 
                        type="text" 
                        id="mobile" 
                        name="mobile" 
                        value="<?php echo htmlspecialchars($mobile); ?>" 
                        placeholder="10-digit mobile number"
                        maxlength="10"
                        required
                    >
                    <small>Exactly 10 digits (e.g., 9876543210)</small>
                </div>

                <!-- Gender -->
                <div class="form-group">
                    <label for="gender">Gender <span class="required">*</span></label>
                    <select id="gender" name="gender" required>
                        <option value="">-- Select Gender --</option>
                        <option value="Male" <?php if ($gender === 'Male') echo 'selected'; ?>>Male</option>
                        <option value="Female" <?php if ($gender === 'Female') echo 'selected'; ?>>Female</option>
                        <option value="Other" <?php if ($gender === 'Other') echo 'selected'; ?>>Other</option>
                    </select>
                </div>

                <!-- Course -->
                <div class="form-group">
                    <label for="course">Course <span class="required">*</span></label>
                    <select id="course" name="course" required>
                        <option value="">-- Select Course --</option>
                        <option value="B.Tech - Computer Science" <?php if ($course === 'B.Tech - Computer Science') echo 'selected'; ?>>B.Tech - Computer Science</option>
                        <option value="B.Tech - Information Technology" <?php if ($course === 'B.Tech - Information Technology') echo 'selected'; ?>>B.Tech - Information Technology</option>
                        <option value="B.Tech - Mechanical Engineering" <?php if ($course === 'B.Tech - Mechanical Engineering') echo 'selected'; ?>>B.Tech - Mechanical Engineering</option>
                        <option value="B.Tech - Civil Engineering" <?php if ($course === 'B.Tech - Civil Engineering') echo 'selected'; ?>>B.Tech - Civil Engineering</option>
                        <option value="B.Tech - Electrical Engineering" <?php if ($course === 'B.Tech - Electrical Engineering') echo 'selected'; ?>>B.Tech - Electrical Engineering</option>
                        <option value="B.Sc - Computer Science" <?php if ($course === 'B.Sc - Computer Science') echo 'selected'; ?>>B.Sc - Computer Science</option>
                        <option value="B.Sc - Physics" <?php if ($course === 'B.Sc - Physics') echo 'selected'; ?>>B.Sc - Physics</option>
                        <option value="B.Sc - Chemistry" <?php if ($course === 'B.Sc - Chemistry') echo 'selected'; ?>>B.Sc - Chemistry</option>
                        <option value="B.A - Business Administration" <?php if ($course === 'B.A - Business Administration') echo 'selected'; ?>>B.A - Business Administration</option>
                    </select>
                </div>

                <!-- Password -->
                <div class="form-group">
                    <label for="password">Password <span class="required">*</span></label>
                    <div class="password-wrapper">
                        <input 
                            type="password" 
                            id="password" 
                            name="password" 
                            placeholder="Create a strong password"
                            required
                        >
                        <button type="button" id="togglePassword" class="toggle-btn">👁</button>
                    </div>
                    <small>Minimum 6 characters</small>
                </div>

                <!-- Confirm Password -->
                <div class="form-group">
                    <label for="confirm_password">Confirm Password <span class="required">*</span></label>
                    <div class="password-wrapper">
                        <input 
                            type="password" 
                            id="confirm_password" 
                            name="confirm_password" 
                            placeholder="Confirm your password"
                            required
                        >
                        <button type="button" id="toggleConfirmPassword" class="toggle-btn">👁</button>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="form-group">
                    <button type="submit" class="submit-btn">Register Now</button>
                </div>

                <!-- Navigation Link -->
                <div class="form-footer">
                    <p>Already registered? <a href="students.php">View all students</a></p>
                </div>

            </form>
        </div>
    </div>

    <script src="script.js"></script>
</body>
</html>
