<?php
/**
 * Login Page with Cloudflare Turnstile
 */

require_once 'config.php';
require_once 'includes/functions.php';

// If already logged in, redirect to dashboard
if (isLoggedIn()) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitizeInput($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $turnstile_token = $_POST['cf-turnstile-response'] ?? '';
    
    // Verify Turnstile
    if (!verifyTurnstile($turnstile_token)) {
        $error = 'Turnstile verification failed. Please try again.';
    } elseif (empty($username) || empty($password)) {
        $error = 'Username and password are required.';
    } else {
        try {
            $stmt = $pdo->prepare('
                SELECT id, username, password, role, class_name, subject
                FROM teachers
                WHERE username = ? AND active = 1
            ');
            $stmt->execute([$username]);
            $teacher = $stmt->fetch();
            
            if ($teacher && verifyPassword($password, $teacher['password'])) {
                // Update last login
                $update_stmt = $pdo->prepare('UPDATE teachers SET last_login = NOW() WHERE id = ?');
                $update_stmt->execute([$teacher['id']]);
                
                // Set session
                startSecureSession();
                $_SESSION['user_id'] = $teacher['id'];
                $_SESSION['username'] = $teacher['username'];
                $_SESSION['role'] = $teacher['role']; // 0 = Admin, 1 = Teacher
                $_SESSION['class_name'] = $teacher['class_name'];
                $_SESSION['subject'] = $teacher['subject'];
                $_SESSION['login_time'] = time();
                
                header('Location: dashboard.php');
                exit;
            } else {
                $error = 'Invalid username or password.';
            }
        } catch (PDOException $e) {
            $error = 'Database error: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - <?php echo APP_NAME; ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="login-container">
        <div class="login-box">
            <h1><?php echo APP_NAME; ?></h1>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input 
                        type="text" 
                        id="username" 
                        name="username" 
                        required 
                        autofocus
                        placeholder="Enter your username"
                    >
                </div>
                
                <div class="form-group">
                    <label for="password">Password</label>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        required
                        placeholder="Enter your password"
                    >
                </div>
                
                <!-- Cloudflare Turnstile Widget -->
                <div class="form-group">
                    <div 
                        class="cf-turnstile" 
                        data-sitekey="<?php echo TURNSTILE_SITE_KEY; ?>"
                        data-theme="light"
                    ></div>
                </div>
                
                <div class="btn-group">
                    <button type="submit" class="btn">Login</button>
                </div>
            </form>
            
            <p style="text-align: center; margin-top: 20px; color: #6b7280; font-size: 13px;">
                For access, please contact your school administrator.
            </p>
        </div>
    </div>
    
    <!-- Cloudflare Turnstile Script -->
    <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
</body>
</html>
