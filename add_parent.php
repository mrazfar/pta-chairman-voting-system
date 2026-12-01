<?php
/**
 * Add New Parent
 */

require_once 'config.php';
require_once 'includes/functions.php';

requireLogin();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $name = sanitizeInput($_POST['name'] ?? '');
        $sex = sanitizeInput($_POST['sex'] ?? '');
        $age = intval($_POST['age'] ?? 0);
        $contact = sanitizeInput($_POST['contact'] ?? '');
        $job_title = sanitizeInput($_POST['job_title'] ?? '');
        $industry = sanitizeInput($_POST['industry'] ?? '');
        
        // Validation
        if (empty($name) || empty($sex) || empty($contact)) {
            throw new Exception('Name, sex, and contact are required.');
        }
        
        if (!validatePhoneNumber($contact)) {
            throw new Exception('Invalid phone number format.');
        }
        
        if ($age < 18 || $age > 100) {
            throw new Exception('Age must be between 18 and 100.');
        }
        
        // Insert parent
        $stmt = $pdo->prepare('
            INSERT INTO parents (name, sex, age, contact, job_title, industry)
            VALUES (?, ?, ?, ?, ?, ?)
        ');
        $stmt->execute([$name, $sex, $age, $contact, $job_title, $industry]);
        $parent_id = $pdo->lastInsertId();
        
        // Insert kids
        if (isset($_POST['kid_name']) && is_array($_POST['kid_name'])) {
            $kid_stmt = $pdo->prepare('
                INSERT INTO parent_kids (parent_id, name, class)
                VALUES (?, ?, ?)
            ');
            foreach ($_POST['kid_name'] as $index => $kid_name) {
                $kid_class = $_POST['kid_class'][$index] ?? '';
                if (!empty($kid_name) && !empty($kid_class)) {
                    $kid_stmt->execute([$parent_id, sanitizeInput($kid_name), sanitizeInput($kid_class)]);
                }
            }
        }
        
        // Insert volunteers
        if (isset($_POST['vol_school']) && is_array($_POST['vol_school'])) {
            $vol_stmt = $pdo->prepare('
                INSERT INTO parent_volunteers (parent_id, school_name, role, duration)
                VALUES (?, ?, ?, ?)
            ');
            foreach ($_POST['vol_school'] as $index => $school) {
                $role = $_POST['vol_role'][$index] ?? '';
                $duration = $_POST['vol_duration'][$index] ?? '';
                if (!empty($school) && !empty($role)) {
                    $vol_stmt->execute([$parent_id, sanitizeInput($school), sanitizeInput($role), sanitizeInput($duration)]);
                }
            }
        }
        
        $success = 'Parent added successfully!';
        // Redirect after 2 seconds
        header('Refresh: 2; url=list_parents.php');
        
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Parent - <?php echo APP_NAME; ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <div class="container">
            <h1><?php echo APP_NAME; ?></h1>
            <div class="navbar">
                <ul class="nav-links">
                    <li><a href="dashboard.php">Dashboard</a></li>
                    <li><a href="list_parents.php">Parents</a></li>
                    <li><a href="vote.php">Vote</a></li>
                    <li><a href="logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
    </header>
    
    <main>
        <div class="container">
            <h2 style="margin-bottom: 30px; color: #1e40af;">Add New Parent</h2>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo $success; ?> Redirecting...</div>
            <?php endif; ?>
            
            <form method="POST" action="" onsubmit="return validateAddParentForm(this)" style="max-width: 800px;">
                <!-- Basic Information -->
                <h3 style="color: #000; margin-top: 30px; margin-bottom: 15px;">Basic Information</h3>
                
                <div class="form-group">
                    <label for="name">Name *</label>
                    <input type="text" id="name" name="name" required placeholder="Full Name">
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="sex">Sex *</label>
                        <select id="sex" name="sex" required>
                            <option value="">Select Sex</option>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="age">Age *</label>
                        <input type="number" id="age" name="age" required min="18" max="100" placeholder="Age">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="contact">Contact (Phone) *</label>
                    <input type="tel" id="contact" name="contact" required placeholder="(123) 456-7890">
                </div>
                
                <!-- Professional Information -->
                <h3 style="color: #000; margin-top: 30px; margin-bottom: 15px;">Professional Information</h3>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="job_title">Job Title</label>
                        <input type="text" id="job_title" name="job_title" placeholder="Job Title">
                    </div>
                    <div class="form-group">
                        <label for="industry">Industry</label>
                        <input type="text" id="industry" name="industry" placeholder="Industry">
                    </div>
                </div>
                
                <!-- Children Information -->
                <h3 style="color: #000; margin-top: 30px; margin-bottom: 15px;">Children in School *</h3>
                <div id="kids-container">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Child Name *</label>
                            <input type="text" name="kid_name[]" placeholder="Child Name" required>
                        </div>
                        <div class="form-group">
                            <label>Class *</label>
                            <input type="text" name="kid_class[]" placeholder="Class" required>
                        </div>
                    </div>
                </div>
                <button type="button" onclick="addKidField()" class="btn btn-secondary" style="margin-bottom: 20px;">+ Add Another Child</button>
                
                <!-- Volunteer Information -->
                <h3 style="color: #000; margin-top: 30px; margin-bottom: 15px;">Volunteer Experience</h3>
                <div id="volunteers-container">
                    <div class="form-row">
                        <div class="form-group">
                            <label>School Name</label>
                            <input type="text" name="vol_school[]" placeholder="School Name">
                        </div>
                        <div class="form-group">
                            <label>Role</label>
                            <input type="text" name="vol_role[]" placeholder="Role">
                        </div>
                        <div class="form-group">
                            <label>Duration</label>
                            <input type="text" name="vol_duration[]" placeholder="e.g., 2 years">
                        </div>
                    </div>
                </div>
                <button type="button" onclick="addVolunteerField()" class="btn btn-secondary" style="margin-bottom: 20px;">+ Add Another Volunteer Experience</button>
                
                <!-- Submit Buttons -->
                <div class="btn-group">
                    <button type="submit" class="btn btn-success">Add Parent</button>
                    <a href="list_parents.php" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </main>
    
    <footer>
        <p>&copy; <?php echo date('Y'); ?> <?php echo APP_NAME; ?>. All rights reserved.</p>
    </footer>
    
    <script src="js/script.js"></script>
</body>
</html>
