<?php
/**
 * Change Password
 */

require_once 'config.php';
require_once 'includes/functions.php';

requireLogin();

$error = '';
$success = '';
$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $current_password = $_POST['current_password'] ?? '';
        $new_password = $_POST['new_password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';
        
        if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
            throw new Exception('All fields are required.');
        }
        
        if (strlen($new_password) < 6) {
            throw new Exception('New password must be at least 6 characters.');
        }
        
        if ($new_password !== $confirm_password) {
            throw new Exception('New passwords do not match.');
        }
        
        // Get current password hash
        $stmt = $pdo->prepare('SELECT password FROM teachers WHERE id = ?');
        $stmt->execute([$user_id]);
        $user = $stmt->fetch();
        
        if (!$user || !verifyPassword($current_password, $user['password'])) {
            throw new Exception('Current password is incorrect.');
        }
        
        // Update password
        $hashed = hashPassword($new_password);
        $update_stmt = $pdo->prepare('UPDATE teachers SET password = ? WHERE id = ?');
        $update_stmt->execute([$hashed, $user_id]);
        
        $success = 'Password changed successfully!';
        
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
    <title>Change Password - <?php echo APP_NAME; ?></title>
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
                    <li><a href="change_password.php">Change Password</a></li>
                    <li><a href="logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
    </header>
    
    <main>
        <div class="container">
            <h2 style="margin-bottom: 30px; color: #1e40af;">🔒 Change Password</h2>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <form method="POST" action="" style="max-width: 500px;">
                <div class="form-group">
                    <label for="current_password">Current Password *</label>
                    <input type="password" id="current_password" name="current_password" required placeholder="Enter your current password">
                </div>
                
                <div class="form-group">
                    <label for="new_password">New Password *</label>
                    <input type="password" id="new_password" name="new_password" required placeholder="At least 6 characters" minlength="6">
                </div>
                
                <div class="form-group">
                    <label for="confirm_password">Confirm New Password *</label>
                    <input type="password" id="confirm_password" name="confirm_password" required placeholder="Re-enter your new password" minlength="6">
                </div>
                
                <div class="btn-group">
                    <button type="submit" class="btn btn-success">Change Password</button>
                    <a href="dashboard.php" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </main>
    
    <footer>
        <p>&copy; <?php echo date('Y'); ?> <?php echo APP_NAME; ?>. All rights reserved.</p>
    </footer>
</body>
</html>
