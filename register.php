<?php
// Start session before any output
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'dbconnect.php';

$success_message = '';
$error_message = '';

// Check for upload/post size errors
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Check if POST data was truncated due to size limit
    if (empty($_POST) && !empty($_SERVER['CONTENT_LENGTH'])) {
        $error_message = "File upload failed: File size exceeds the maximum allowed limit (50MB). Please reduce file size and try again.";
    } else {
        // Process form submission
        $first_name = isset($_POST['first_name']) ? mysqli_real_escape_string($conn, $_POST['first_name']) : '';
        $last_name = isset($_POST['last_name']) ? mysqli_real_escape_string($conn, $_POST['last_name']) : '';
        $username = isset($_POST['username']) ? mysqli_real_escape_string($conn, $_POST['username']) : '';
        $password = isset($_POST['password']) && !empty($_POST['password']) ? password_hash($_POST['password'], PASSWORD_DEFAULT) : '';
        $gender = mysqli_real_escape_string($conn, $_POST['gender'] ?? '');
        $dob = mysqli_real_escape_string($conn, $_POST['dob'] ?? '');
        $email = isset($_POST['email']) ? mysqli_real_escape_string($conn, $_POST['email']) : '';
        $phone = mysqli_real_escape_string($conn, $_POST['phone'] ?? '');
        $alt_phone = mysqli_real_escape_string($conn, $_POST['alt_phone'] ?? '');
        $website = mysqli_real_escape_string($conn, $_POST['website'] ?? '');
        $address_line1 = mysqli_real_escape_string($conn, $_POST['address_line1'] ?? '');
        $address_line2 = mysqli_real_escape_string($conn, $_POST['address_line2'] ?? '');
        $city = mysqli_real_escape_string($conn, $_POST['city'] ?? '');
        $state = mysqli_real_escape_string($conn, $_POST['state'] ?? '');
        $postal_code = mysqli_real_escape_string($conn, $_POST['postal_code'] ?? '');
        $nationality = mysqli_real_escape_string($conn, $_POST['nationality'] ?? '');
        $bio = mysqli_real_escape_string($conn, $_POST['bio'] ?? '');
        $security_question = mysqli_real_escape_string($conn, $_POST['security_question'] ?? '');
        $security_answer = mysqli_real_escape_string($conn, $_POST['security_answer'] ?? '');
        $two_factor_auth = isset($_POST['two_factor_auth']) ? 1 : 0;
        $accept_terms = isset($_POST['accept_terms']) ? 1 : 0;
        $subscribe_newsletter = isset($_POST['subscribe_newsletter']) ? 1 : 0;
        $contact_method = mysqli_real_escape_string($conn, $_POST['contact_method'] ?? '');
        $color_theme = mysqli_real_escape_string($conn, $_POST['color_theme'] ?? '#667eea');
        $meeting_time = mysqli_real_escape_string($conn, $_POST['meeting_time'] ?? '');
        $availability_date = mysqli_real_escape_string($conn, $_POST['availability_date'] ?? '');
        $skill_level = mysqli_real_escape_string($conn, $_POST['skill_level'] ?? 5);

        // Handle file uploads
        $profile_image = '';
        $document_file = '';

        // Create upload directories if they don't exist
        if (!file_exists('uploads/images')) {
            mkdir('uploads/images', 0777, true);
        }
        if (!file_exists('uploads/documents')) {
            mkdir('uploads/documents', 0777, true);
        }

        // Upload profile picture
        if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] == 0) {
            $allowed_images = ['image/jpeg', 'image/png', 'image/gif', 'image/jpg'];
            $file_type = $_FILES['profile_picture']['type'];
            if (in_array($file_type, $allowed_images)) {
                $file_extension = pathinfo($_FILES['profile_picture']['name'], PATHINFO_EXTENSION);
                $profile_image = 'uploads/images/' . uniqid() . '_' . time() . '.' . $file_extension;
                move_uploaded_file($_FILES['profile_picture']['tmp_name'], $profile_image);
            }
        }

        // Upload supporting document
        if (isset($_FILES['document_file']) && $_FILES['document_file']['error'] == 0) {
            $allowed_docs = ['application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'image/jpeg', 'image/png'];
            $file_type = $_FILES['document_file']['type'];
            if (in_array($file_type, $allowed_docs)) {
                $file_extension = pathinfo($_FILES['document_file']['name'], PATHINFO_EXTENSION);
                $document_file = 'uploads/documents/' . uniqid() . '_' . time() . '.' . $file_extension;
                move_uploaded_file($_FILES['document_file']['tmp_name'], $document_file);
            }
        }

        // Validate required fields
        if (empty($first_name) || empty($last_name) || empty($username) || empty($email) || empty($_POST['password'])) {
            $error_message = "Please fill in all required fields.";
        } else {
            // Check if username or email already exists
            $check_query = "SELECT id FROM registrations WHERE username = '$username' OR email = '$email'";
            $result = $conn->query($check_query);
            
            if ($result->num_rows > 0) {
                $error_message = "Username or Email already exists. Please choose a different one.";
            } else {
                // Insert into database
                $sql = "INSERT INTO registrations (
                    first_name, last_name, username, password, gender, dob, email, phone, alt_phone,
                    website, address_line1, address_line2, city, state, postal_code, nationality, bio,
                    security_question, security_answer, two_factor_auth, accept_terms, subscribe_newsletter,
                    contact_method, color_theme, meeting_time, availability_date, skill_level,
                    profile_image, document_file
                ) VALUES (
                    '$first_name', '$last_name', '$username', '$password', '$gender', '$dob', '$email',
                    '$phone', '$alt_phone', '$website', '$address_line1', '$address_line2', '$city',
                    '$state', '$postal_code', '$nationality', '$bio', '$security_question', '$security_answer',
                    $two_factor_auth, $accept_terms, $subscribe_newsletter, '$contact_method', '$color_theme',
                    '$meeting_time', '$availability_date', $skill_level, '$profile_image', '$document_file'
                )";

                if ($conn->query($sql) === TRUE) {
                    $success_message = "Registration Successful!";
                    $_SESSION['success_message'] = $success_message;
                    header("Location: view.php");
                    exit();
                } else {
                    $error_message = "Error: " . $conn->error;
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Form - Online Registration System</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="script.js"></script>
</head>
<body>
    <header>
        <div class="container">
            <h1>🎯 Online Registration System</h1>
            <nav>
                <a href="index.php">Home</a>
                <a href="register.php">Registration</a>
                <a href="view.php">View Registrations</a>
            </nav>
        </div>
    </header>

    <main class="container">
        <div class="form-container">
            <h2>Registration Form</h2>
            
            <?php if ($error_message): ?>
                <div class="error-message" style="display: block; background: #e74c3c; color: white; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                    <?php echo $error_message; ?>
                </div>
            <?php endif; ?>

            <form id="registration_form" method="POST" enctype="multipart/form-data">
                
                <!-- PERSONAL INFORMATION -->
                <div class="form-section">
                    <h3>👤 Personal Information</h3>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="first_name">First Name <span style="color: red;">*</span></label>
                            <input type="text" id="first_name" name="first_name" required>
                            <div class="error-message" id="first_name_error"></div>
                        </div>
                        
                        <div class="form-group">
                            <label for="last_name">Last Name <span style="color: red;">*</span></label>
                            <input type="text" id="last_name" name="last_name" required>
                            <div class="error-message" id="last_name_error"></div>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="username">Username <span style="color: red;">*</span></label>
                            <input type="text" id="username" name="username" required>
                            <div class="error-message" id="username_error"></div>
                        </div>
                        
                        <div class="form-group">
                            <label for="password">Password <span style="color: red;">*</span></label>
                            <input type="password" id="password" name="password" required>
                            <div id="password_strength" style="font-size: 0.9em; margin-top: 5px;"></div>
                            <div class="error-message" id="password_error"></div>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="confirm_password">Confirm Password <span style="color: red;">*</span></label>
                            <input type="password" id="confirm_password" name="confirm_password" required>
                            <div class="error-message" id="confirm_password_error"></div>
                        </div>
                        
                        <div class="form-group">
                            <label>Gender</label>
                            <div class="radio-group">
                                <label><input type="radio" name="gender" value="Male"> Male</label>
                                <label><input type="radio" name="gender" value="Female"> Female</label>
                                <label><input type="radio" name="gender" value="Other"> Other</label>
                            </div>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="dob">Date of Birth</label>
                            <input type="date" id="dob" name="dob">
                        </div>
                        
                        <div class="form-group">
                            <label for="profile_picture">Profile Picture</label>
                            <input type="file" id="profile_picture" name="profile_picture" accept="image/*">
                            <div id="profile_preview" style="display: none;"></div>
                            <div class="error-message" id="profile_picture_error"></div>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="nationality">Nationality</label>
                            <select id="nationality" name="nationality">
                                <option value="">Select Nationality</option>
                                <option value="USA">USA</option>
                                <option value="UK">UK</option>
                                <option value="Canada">Canada</option>
                                <option value="Australia">Australia</option>
                                <option value="India">India</option>
                                <option value="Germany">Germany</option>
                                <option value="France">France</option>
                                <option value="Japan">Japan</option>
                                <option value="China">China</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="bio">Bio / About You</label>
                        <textarea id="bio" name="bio" rows="4" placeholder="Tell us about yourself..."></textarea>
                    </div>
                </div>

                <!-- CONTACT DETAILS -->
                <div class="form-section">
                    <h3>📞 Contact Details</h3>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="email">Email Address <span style="color: red;">*</span></label>
                            <input type="email" id="email" name="email" required>
                            <div class="error-message" id="email_error"></div>
                        </div>
                        
                        <div class="form-group">
                            <label for="confirm_email">Confirm Email <span style="color: red;">*</span></label>
                            <input type="email" id="confirm_email" name="confirm_email" required>
                            <div class="error-message" id="confirm_email_error"></div>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <input type="tel" id="phone" name="phone">
                            <div class="error-message" id="phone_error"></div>
                        </div>
                        
                        <div class="form-group">
                            <label for="alt_phone">Alternate Phone</label>
                            <input type="tel" id="alt_phone" name="alt_phone">
                            <div class="error-message" id="alt_phone_error"></div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="website">Website / Portfolio</label>
                        <input type="url" id="website" name="website" placeholder="https://example.com">
                        <div class="error-message" id="website_error"></div>
                    </div>

                    <div class="form-group">
                        <label for="address_line1">Address Line 1</label>
                        <input type="text" id="address_line1" name="address_line1">
                    </div>

                    <div class="form-group">
                        <label for="address_line2">Address Line 2</label>
                        <input type="text" id="address_line2" name="address_line2">
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="city">City</label>
                            <input type="text" id="city" name="city">
                        </div>
                        
                        <div class="form-group">
                            <label for="state">State / Province</label>
                            <input type="text" id="state" name="state">
                        </div>
                        
                        <div class="form-group">
                            <label for="postal_code">Postal / ZIP Code</label>
                            <input type="number" id="postal_code" name="postal_code">
                        </div>
                    </div>
                </div>

                <!-- ACCOUNT & SECURITY -->
                <div class="form-section">
                    <h3>🛡 Account & Security</h3>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="security_question">Security Question</label>
                            <select id="security_question" name="security_question">
                                <option value="">Select a Security Question</option>
                                <option value="What is your mother's maiden name?">What is your mother's maiden name?</option>
                                <option value="What city were you born in?">What city were you born in?</option>
                                <option value="What was the name of your first pet?">What was the name of your first pet?</option>
                                <option value="What is your favorite book?">What is your favorite book?</option>
                                <option value="What school did you attend?">What school did you attend?</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="security_answer">Security Answer</label>
                            <input type="text" id="security_answer" name="security_answer">
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="checkbox-group">
                            <label><input type="checkbox" id="two_factor_auth" name="two_factor_auth" value="1"> Enable Two-Factor Authentication</label>
                            <label><input type="checkbox" id="accept_terms" name="accept_terms" value="1" required> Accept Terms & Conditions <span style="color: red;">*</span></label>
                            <label><input type="checkbox" id="subscribe_newsletter" name="subscribe_newsletter" value="1"> Subscribe to Newsletter</label>
                        </div>
                        <div class="error-message" id="accept_terms_error"></div>
                    </div>
                </div>

                <!-- PREFERENCES & ADDITIONAL INFO -->
                <div class="form-section">
                    <h3>⚙ Preferences & Additional Info</h3>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Preferred Contact Method</label>
                            <div class="radio-group">
                                <label><input type="radio" name="contact_method" value="Email"> Email</label>
                                <label><input type="radio" name="contact_method" value="Phone"> Phone</label>
                                <label><input type="radio" name="contact_method" value="SMS"> SMS</label>
                                <label><input type="radio" name="contact_method" value="WhatsApp"> WhatsApp</label>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="color_theme">Profile Color Theme</label>
                            <input type="color" id="color_theme" name="color_theme" value="#667eea">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="meeting_time">Preferred Meeting Time</label>
                            <input type="time" id="meeting_time" name="meeting_time">
                        </div>
                        
                        <div class="form-group">
                            <label for="availability_date">Availability Date</label>
                            <input type="datetime-local" id="availability_date" name="availability_date">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="skill_level">Skill Level: <span id="skill_level_value">5</span></label>
                        <div class="range-display">
                            <input type="range" id="skill_level" name="skill_level" min="1" max="10" value="5">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="document_file">Supporting Document (PDF, DOC, Image)</label>
                        <input type="file" id="document_file" name="document_file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                        <div class="error-message" id="document_file_error"></div>
                    </div>
                </div>

                <button type="submit" class="submit-btn">Submit Registration</button>
            </form>
        </div>
    </main>

    <footer>
        <div class="container">
            <p>&copy; 2024 Online Registration System. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>

