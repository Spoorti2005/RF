<?php
session_start();
require_once 'dbconnect.php';

$success_message = '';
$error_message = '';

// Handle delete
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = intval($_GET['delete']);
    
    // Get file paths before deleting
    $query = "SELECT profile_image, document_file FROM registrations WHERE id = $id";
    $result = $conn->query($query);
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        // Delete files if they exist
        if (!empty($row['profile_image']) && file_exists($row['profile_image'])) {
            unlink($row['profile_image']);
        }
        if (!empty($row['document_file']) && file_exists($row['document_file'])) {
            unlink($row['document_file']);
        }
    }
    
    $sql = "DELETE FROM registrations WHERE id = $id";
    if ($conn->query($sql) === TRUE) {
        $success_message = "Record deleted successfully!";
    } else {
        $error_message = "Error deleting record: " . $conn->error;
    }
}

// Handle update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_id'])) {
    $id = intval($_POST['update_id']);
    $first_name = mysqli_real_escape_string($conn, $_POST['first_name']);
    $last_name = mysqli_real_escape_string($conn, $_POST['last_name']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $gender = mysqli_real_escape_string($conn, $_POST['gender'] ?? '');
    $dob = mysqli_real_escape_string($conn, $_POST['dob'] ?? '');
    $email = mysqli_real_escape_string($conn, $_POST['email']);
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
    $subscribe_newsletter = isset($_POST['subscribe_newsletter']) ? 1 : 0;
    $contact_method = mysqli_real_escape_string($conn, $_POST['contact_method'] ?? '');
    $color_theme = mysqli_real_escape_string($conn, $_POST['color_theme'] ?? '#667eea');
    $meeting_time = mysqli_real_escape_string($conn, $_POST['meeting_time'] ?? '');
    $availability_date = mysqli_real_escape_string($conn, $_POST['availability_date'] ?? '');
    $skill_level = mysqli_real_escape_string($conn, $_POST['skill_level'] ?? 5);

    // Handle file uploads
    $profile_image = '';
    $document_file = '';

    // Get existing file paths
    $existing_query = "SELECT profile_image, document_file FROM registrations WHERE id = $id";
    $existing_result = $conn->query($existing_query);
    $existing_row = $existing_result->fetch_assoc();
    $profile_image = $existing_row['profile_image'];
    $document_file = $existing_row['document_file'];

    // Upload new profile picture if provided
    if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] == 0) {
        $allowed_images = ['image/jpeg', 'image/png', 'image/gif', 'image/jpg'];
        $file_type = $_FILES['profile_picture']['type'];
        if (in_array($file_type, $allowed_images)) {
            // Delete old image
            if (!empty($profile_image) && file_exists($profile_image)) {
                unlink($profile_image);
            }
            $file_extension = pathinfo($_FILES['profile_picture']['name'], PATHINFO_EXTENSION);
            $profile_image = 'uploads/images/' . uniqid() . '_' . time() . '.' . $file_extension;
            move_uploaded_file($_FILES['profile_picture']['tmp_name'], $profile_image);
        }
    }

    // Upload new document if provided
    if (isset($_FILES['document_file']) && $_FILES['document_file']['error'] == 0) {
        $allowed_docs = ['application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'image/jpeg', 'image/png'];
        $file_type = $_FILES['document_file']['type'];
        if (in_array($file_type, $allowed_docs)) {
            // Delete old document
            if (!empty($document_file) && file_exists($document_file)) {
                unlink($document_file);
            }
            $file_extension = pathinfo($_FILES['document_file']['name'], PATHINFO_EXTENSION);
            $document_file = 'uploads/documents/' . uniqid() . '_' . time() . '.' . $file_extension;
            move_uploaded_file($_FILES['document_file']['tmp_name'], $document_file);
        }
    }

    // Update password if provided
    $password_update = '';
    if (!empty($_POST['password'])) {
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $password_update = ", password = '$password'";
    }

    $sql = "UPDATE registrations SET 
        first_name = '$first_name',
        last_name = '$last_name',
        username = '$username',
        gender = '$gender',
        dob = '$dob',
        email = '$email',
        phone = '$phone',
        alt_phone = '$alt_phone',
        website = '$website',
        address_line1 = '$address_line1',
        address_line2 = '$address_line2',
        city = '$city',
        state = '$state',
        postal_code = '$postal_code',
        nationality = '$nationality',
        bio = '$bio',
        security_question = '$security_question',
        security_answer = '$security_answer',
        two_factor_auth = $two_factor_auth,
        subscribe_newsletter = $subscribe_newsletter,
        contact_method = '$contact_method',
        color_theme = '$color_theme',
        meeting_time = '$meeting_time',
        availability_date = '$availability_date',
        skill_level = $skill_level,
        profile_image = '$profile_image',
        document_file = '$document_file'
        $password_update
        WHERE id = $id";

    if ($conn->query($sql) === TRUE) {
        $success_message = "Record updated successfully!";
        $_SESSION['success_message'] = $success_message;
        header("Location: view.php");
        exit();
    } else {
        $error_message = "Error updating record: " . $conn->error;
    }
}

// Get record for editing
$edit_record = null;
if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $edit_id = intval($_GET['edit']);
    $query = "SELECT * FROM registrations WHERE id = $edit_id";
    $result = $conn->query($query);
    if ($result->num_rows > 0) {
        $edit_record = $result->fetch_assoc();
    }
}

// Fetch all records
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$where_clause = '';
if (!empty($search)) {
    $where_clause = "WHERE first_name LIKE '%$search%' OR last_name LIKE '%$search%' OR email LIKE '%$search%' OR city LIKE '%$search%'";
}

$query = "SELECT * FROM registrations $where_clause ORDER BY created_at DESC";
$result = $conn->query($query);

// Display success message from session
if (isset($_SESSION['success_message'])) {
    $success_message = $_SESSION['success_message'];
    unset($_SESSION['success_message']);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Registrations - Online Registration System</title>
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
        <?php if ($success_message): ?>
            <div class="success-message" style="display: block;">
                <?php echo $success_message; ?>
            </div>
        <?php endif; ?>

        <?php if ($error_message): ?>
            <div class="error-message" style="display: block; background: #e74c3c; color: white; padding: 15px; border-radius: 8px; margin: 20px 0;">
                <?php echo $error_message; ?>
            </div>
        <?php endif; ?>

        <!-- Edit Modal -->
        <?php if ($edit_record): ?>
        <div id="editModal" class="modal" style="display: block;">
            <div class="modal-content">
                <span class="close" onclick="window.location.href='view.php'">&times;</span>
                <h2>Edit Registration</h2>
                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="update_id" value="<?php echo $edit_record['id']; ?>">
                    
                    <div class="form-section">
                        <h3>Personal Information</h3>
                        <div class="form-row">
                            <div class="form-group">
                                <label>First Name</label>
                                <input type="text" name="first_name" value="<?php echo htmlspecialchars($edit_record['first_name']); ?>" required>
                            </div>
                            <div class="form-group">
                                <label>Last Name</label>
                                <input type="text" name="last_name" value="<?php echo htmlspecialchars($edit_record['last_name']); ?>" required>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Username</label>
                                <input type="text" name="username" value="<?php echo htmlspecialchars($edit_record['username']); ?>" required>
                            </div>
                            <div class="form-group">
                                <label>Password (leave blank to keep current)</label>
                                <input type="password" name="password">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Gender</label>
                                <div class="radio-group">
                                    <label><input type="radio" name="gender" value="Male" <?php echo $edit_record['gender'] == 'Male' ? 'checked' : ''; ?>> Male</label>
                                    <label><input type="radio" name="gender" value="Female" <?php echo $edit_record['gender'] == 'Female' ? 'checked' : ''; ?>> Female</label>
                                    <label><input type="radio" name="gender" value="Other" <?php echo $edit_record['gender'] == 'Other' ? 'checked' : ''; ?>> Other</label>
                                </div>
                            </div>
                            <div class="form-group">
                                <label>Date of Birth</label>
                                <input type="date" name="dob" value="<?php echo $edit_record['dob']; ?>">
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Profile Picture</label>
                            <?php if (!empty($edit_record['profile_image'])): ?>
                                <p>Current: <img src="<?php echo $edit_record['profile_image']; ?>" style="width: 50px; height: 50px; border-radius: 50%;"></p>
                            <?php endif; ?>
                            <input type="file" name="profile_picture" accept="image/*">
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Nationality</label>
                                <select name="nationality">
                                    <option value="">Select Nationality</option>
                                    <?php
                                    $nationalities = ['USA', 'UK', 'Canada', 'Australia', 'India', 'Germany', 'France', 'Japan', 'China', 'Other'];
                                    foreach ($nationalities as $nat) {
                                        $selected = $edit_record['nationality'] == $nat ? 'selected' : '';
                                        echo "<option value='$nat' $selected>$nat</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Bio</label>
                            <textarea name="bio" rows="3"><?php echo htmlspecialchars($edit_record['bio']); ?></textarea>
                        </div>
                    </div>

                    <div class="form-section">
                        <h3>Contact Details</h3>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Email</label>
                                <input type="email" name="email" value="<?php echo htmlspecialchars($edit_record['email']); ?>" required>
                            </div>
                            <div class="form-group">
                                <label>Phone</label>
                                <input type="tel" name="phone" value="<?php echo htmlspecialchars($edit_record['phone']); ?>">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Alternate Phone</label>
                                <input type="tel" name="alt_phone" value="<?php echo htmlspecialchars($edit_record['alt_phone']); ?>">
                            </div>
                            <div class="form-group">
                                <label>Website</label>
                                <input type="url" name="website" value="<?php echo htmlspecialchars($edit_record['website']); ?>">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Address Line 1</label>
                                <input type="text" name="address_line1" value="<?php echo htmlspecialchars($edit_record['address_line1']); ?>">
                            </div>
                            <div class="form-group">
                                <label>Address Line 2</label>
                                <input type="text" name="address_line2" value="<?php echo htmlspecialchars($edit_record['address_line2']); ?>">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>City</label>
                                <input type="text" name="city" value="<?php echo htmlspecialchars($edit_record['city']); ?>">
                            </div>
                            <div class="form-group">
                                <label>State</label>
                                <input type="text" name="state" value="<?php echo htmlspecialchars($edit_record['state']); ?>">
                            </div>
                            <div class="form-group">
                                <label>Postal Code</label>
                                <input type="number" name="postal_code" value="<?php echo htmlspecialchars($edit_record['postal_code']); ?>">
                            </div>
                        </div>
                    </div>

                    <div class="form-section">
                        <h3>Security & Preferences</h3>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Security Question</label>
                                <select name="security_question">
                                    <option value="">Select a Security Question</option>
                                    <?php
                                    $questions = [
                                        "What is your mother's maiden name?",
                                        "What city were you born in?",
                                        "What was the name of your first pet?",
                                        "What is your favorite book?",
                                        "What school did you attend?"
                                    ];
                                    foreach ($questions as $q) {
                                        $selected = $edit_record['security_question'] == $q ? 'selected' : '';
                                        echo "<option value='$q' $selected>$q</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Security Answer</label>
                                <input type="text" name="security_answer" value="<?php echo htmlspecialchars($edit_record['security_answer']); ?>">
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="checkbox-group">
                                <label><input type="checkbox" name="two_factor_auth" value="1" <?php echo $edit_record['two_factor_auth'] ? 'checked' : ''; ?>> Two-Factor Auth</label>
                                <label><input type="checkbox" name="subscribe_newsletter" value="1" <?php echo $edit_record['subscribe_newsletter'] ? 'checked' : ''; ?>> Newsletter</label>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Contact Method</label>
                                <div class="radio-group">
                                    <label><input type="radio" name="contact_method" value="Email" <?php echo $edit_record['contact_method'] == 'Email' ? 'checked' : ''; ?>> Email</label>
                                    <label><input type="radio" name="contact_method" value="Phone" <?php echo $edit_record['contact_method'] == 'Phone' ? 'checked' : ''; ?>> Phone</label>
                                    <label><input type="radio" name="contact_method" value="SMS" <?php echo $edit_record['contact_method'] == 'SMS' ? 'checked' : ''; ?>> SMS</label>
                                    <label><input type="radio" name="contact_method" value="WhatsApp" <?php echo $edit_record['contact_method'] == 'WhatsApp' ? 'checked' : ''; ?>> WhatsApp</label>
                                </div>
                            </div>
                            <div class="form-group">
                                <label>Color Theme</label>
                                <input type="color" name="color_theme" value="<?php echo htmlspecialchars($edit_record['color_theme']); ?>">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Meeting Time</label>
                                <input type="time" name="meeting_time" value="<?php echo $edit_record['meeting_time']; ?>">
                            </div>
                            <div class="form-group">
                                <label>Availability Date</label>
                                <input type="datetime-local" name="availability_date" value="<?php echo !empty($edit_record['availability_date']) ? date('Y-m-d\TH:i', strtotime($edit_record['availability_date'])) : ''; ?>">
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Skill Level: <span id="edit_skill_level_value"><?php echo $edit_record['skill_level']; ?></span></label>
                            <input type="range" name="skill_level" min="1" max="10" value="<?php echo $edit_record['skill_level']; ?>" oninput="document.getElementById('edit_skill_level_value').textContent = this.value">
                        </div>
                        <div class="form-group">
                            <label>Supporting Document</label>
                            <?php if (!empty($edit_record['document_file'])): ?>
                                <p>Current: <a href="<?php echo $edit_record['document_file']; ?>" target="_blank">View Document</a></p>
                            <?php endif; ?>
                            <input type="file" name="document_file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                        </div>
                    </div>

                    <button type="submit" class="submit-btn">Update Registration</button>
                    <a href="view.php" class="btn" style="background: #95a5a6; margin-left: 10px;">Cancel</a>
                </form>
            </div>
        </div>
        <?php endif; ?>

        <div class="table-container">
            <h2>All Registrations</h2>
            
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 15px;">
                <a href="register.php" class="btn btn-add">+ Add New Registration</a>
                
                <form method="GET" style="display: flex; gap: 10px;">
                    <input type="text" id="search_input" name="search" placeholder="Search by name, email, or city..." 
                           value="<?php echo htmlspecialchars($search); ?>" style="padding: 10px; border: 2px solid #ddd; border-radius: 8px; min-width: 250px;">
                    <button type="submit" class="btn" style="background: #3498db;">Search</button>
                    <?php if (!empty($search)): ?>
                        <a href="view.php" class="btn" style="background: #95a5a6;">Clear</a>
                    <?php endif; ?>
                </form>
            </div>

            <?php if ($result->num_rows > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Profile</th>
                            <th>Name</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>City</th>
                            <th>Document</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $row['id']; ?></td>
                                <td>
                                    <?php if (!empty($row['profile_image']) && file_exists($row['profile_image'])): ?>
                                        <img src="<?php echo $row['profile_image']; ?>" alt="Profile">
                                    <?php else: ?>
                                        <div style="width: 50px; height: 50px; background: #ddd; border-radius: 50%; display: flex; align-items: center; justify-content: center;">N/A</div>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo htmlspecialchars($row['first_name'] . ' ' . $row['last_name']); ?></td>
                                <td><?php echo htmlspecialchars($row['username']); ?></td>
                                <td><?php echo htmlspecialchars($row['email']); ?></td>
                                <td><?php echo htmlspecialchars($row['phone']); ?></td>
                                <td><?php echo htmlspecialchars($row['city']); ?></td>
                                <td>
                                    <?php if (!empty($row['document_file']) && file_exists($row['document_file'])): ?>
                                        <a href="<?php echo $row['document_file']; ?>" target="_blank" class="btn btn-view">View</a>
                                    <?php else: ?>
                                        N/A
                                    <?php endif; ?>
                                </td>
                                <td><?php echo date('Y-m-d H:i', strtotime($row['created_at'])); ?></td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="view.php?edit=<?php echo $row['id']; ?>" class="btn btn-edit">Edit</a>
                                        <a href="view.php?delete=<?php echo $row['id']; ?>" class="btn btn-delete" onclick="return confirm('Are you sure you want to delete this record?');">Delete</a>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p style="text-align: center; padding: 40px; font-size: 1.2em; color: #666;">
                    No registrations found. <a href="register.php">Register a new user</a>
                </p>
            <?php endif; ?>
        </div>
    </main>

    <footer>
        <div class="container">
            <p>&copy; 2024 Online Registration System. All rights reserved.</p>
        </div>
    </footer>

    <script>
        // Close modal on outside click
        window.onclick = function(event) {
            const modal = document.getElementById('editModal');
            if (event.target == modal) {
                window.location.href = 'view.php';
            }
        }
    </script>
</body>
</html>

