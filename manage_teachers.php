<?php
/**
 * Manage Teachers (Admin Only)
 */

require_once 'config.php';
require_once 'includes/functions.php';

requireAdmin();

$error = '';
$success = '';

// Get all teachers
$teachers_stmt = $pdo->query('SELECT * FROM teachers ORDER BY username ASC');
$teachers = $teachers_stmt->fetchAll();

// Add/Edit Teacher
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    try {
        if ($_POST['action'] === 'add') {
            $username = sanitizeInput($_POST['username'] ?? '');
            $password = $_POST['password'] ?? '';
            $class_name = sanitizeInput($_POST['class_name'] ?? '');
            $subject = sanitizeInput($_POST['subject'] ?? '');
            $role = intval($_POST['role'] ?? 1);
            
            if (empty($username) || empty($password)) {
                throw new Exception('Username and password are required.');
            }
            
            if (strlen($password) < 6) {
                throw new Exception('Password must be at least 6 characters.');
            }
            
            // Check if username exists
            $check = $pdo->prepare('SELECT id FROM teachers WHERE username = ?');
            $check->execute([$username]);
            if ($check->fetch()) {
                throw new Exception('Username already exists.');
            }
            
            $hashed_password = hashPassword($password);
            $stmt = $pdo->prepare('
                INSERT INTO teachers (username, password, class_name, subject, role)
                VALUES (?, ?, ?, ?, ?)
            ');
            $stmt->execute([$username, $hashed_password, $class_name, $subject, $role]);
            $success = 'Teacher added successfully!';
            
        } elseif ($_POST['action'] === 'edit') {
            $teacher_id = intval($_POST['teacher_id'] ?? 0);
            $username = sanitizeInput($_POST['username'] ?? '');
            $class_name = sanitizeInput($_POST['class_name'] ?? '');
            $subject = sanitizeInput($_POST['subject'] ?? '');
            $role = intval($_POST['role'] ?? 1);
            $password = $_POST['password'] ?? '';
            
            if (empty($username)) {
                throw new Exception('Username is required.');
            }
            
            // Check if username exists for other teachers
            $check = $pdo->prepare('SELECT id FROM teachers WHERE username = ? AND id != ?');
            $check->execute([$username, $teacher_id]);
            if ($check->fetch()) {
                throw new Exception('Username already exists.');
            }
            
            if (!empty($password)) {
                if (strlen($password) < 6) {
                    throw new Exception('Password must be at least 6 characters.');
                }
                $hashed_password = hashPassword($password);
                $stmt = $pdo->prepare('
                    UPDATE teachers
                    SET username = ?, password = ?, class_name = ?, subject = ?, role = ?
                    WHERE id = ?
                ');
                $stmt->execute([$username, $hashed_password, $class_name, $subject, $role, $teacher_id]);
            } else {
                $stmt = $pdo->prepare('
                    UPDATE teachers
                    SET username = ?, class_name = ?, subject = ?, role = ?
                    WHERE id = ?
                ');
                $stmt->execute([$username, $class_name, $subject, $role, $teacher_id]);
            }
            $success = 'Teacher updated successfully!';
            
        } elseif ($_POST['action'] === 'delete') {
            $teacher_id = intval($_POST['teacher_id'] ?? 0);
            
            // Don't allow deleting if it's the last admin
            $admin_count = $pdo->prepare('SELECT COUNT(*) as count FROM teachers WHERE role = 0');
            $admin_count->execute();
            $admin_data = $admin_count->fetch();
            
            $current_teacher = $pdo->prepare('SELECT role FROM teachers WHERE id = ?');
            $current_teacher->execute([$teacher_id]);
            $current_data = $current_teacher->fetch();
            
            if ($current_data['role'] == 0 && $admin_data['count'] <= 1) {
                throw new Exception('Cannot delete the last admin user.');
            }
            
            $stmt = $pdo->prepare('DELETE FROM teachers WHERE id = ?');
            $stmt->execute([$teacher_id]);
            $success = 'Teacher deleted successfully!';
        }
        
        // Refresh teachers list
        $teachers_stmt = $pdo->query('SELECT * FROM teachers ORDER BY username ASC');
        $teachers = $teachers_stmt->fetchAll();
        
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
    <title>Manage Teachers - <?php echo APP_NAME; ?></title>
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
                    <li><a href="manage_teachers.php">Manage Teachers</a></li>
                    <li><a href="logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
    </header>
    
    <main>
        <div class="container">
            <h2 style="margin-bottom: 30px; color: #1e40af;">👥 Manage Teachers</h2>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <!-- Add Teacher Form -->
            <div class="card" style="margin-bottom: 30px;">
                <div class="card-header">➕ Add New Teacher</div>
                <div class="card-body">
                    <form method="POST" action="" style="max-width: 600px;">
                        <input type="hidden" name="action" value="add">
                        
                        <div class="form-group">
                            <label for="username">Username *</label>
                            <input type="text" id="username" name="username" required placeholder="Username">
                        </div>
                        
                        <div class="form-group">
                            <label for="password">Password *</label>
                            <input type="password" id="password" name="password" required placeholder="At least 6 characters">
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="class_name">Class (Optional)</label>
                                <input type="text" id="class_name" name="class_name" placeholder="e.g., Grade 5A">
                            </div>
                            <div class="form-group">
                                <label for="subject">Subject (Optional)</label>
                                <input type="text" id="subject" name="subject" placeholder="e.g., Mathematics">
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="role">Role *</label>
                            <select id="role" name="role" required>
                                <option value="1">Teacher</option>
                                <option value="0">Admin</option>
                            </select>
                        </div>
                        
                        <button type="submit" class="btn btn-success">Add Teacher</button>
                    </form>
                </div>
            </div>
            
            <!-- Teachers List -->
            <div class="card">
                <div class="card-header">Teachers List</div>
                <div class="card-body">
                    <table>
                        <thead>
                            <tr>
                                <th>Username</th>
                                <th>Class</th>
                                <th>Subject</th>
                                <th>Role</th>
                                <th>Last Login</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($teachers as $teacher): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($teacher['username']); ?></td>
                                    <td><?php echo htmlspecialchars($teacher['class_name'] ?? '-'); ?></td>
                                    <td><?php echo htmlspecialchars($teacher['subject'] ?? '-'); ?></td>
                                    <td>
                                        <span style="background-color: <?php echo $teacher['role'] == 0 ? '#fef3c7' : '#dbeafe'; ?>; padding: 4px 8px; border-radius: 4px; font-size: 12px;">
                                            <?php echo $teacher['role'] == 0 ? 'Admin' : 'Teacher'; ?>
                                        </span>
                                    </td>
                                    <td><?php echo $teacher['last_login'] ? date('M d, Y H:i', strtotime($teacher['last_login'])) : 'Never'; ?></td>
                                    <td>
                                        <span style="color: <?php echo $teacher['active'] ? '#10b981' : '#ef4444'; ?>;">
                                            <?php echo $teacher['active'] ? '✓ Active' : '✗ Inactive'; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <button 
                                            type="button" 
                                            class="btn btn-secondary" 
                                            style="padding: 5px 10px; font-size: 12px;"
                                            onclick="editTeacher(<?php echo htmlspecialchars(json_encode($teacher)); ?>)"
                                        >Edit</button>
                                        <form method="POST" action="" style="display: inline;">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="teacher_id" value="<?php echo $teacher['id']; ?>">
                                            <button 
                                                type="submit" 
                                                class="btn btn-danger" 
                                                style="padding: 5px 10px; font-size: 12px;"
                                                onclick="return confirm('Delete this teacher?');"
                                            >Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
    
    <footer>
        <p>&copy; <?php echo date('Y'); ?> <?php echo APP_NAME; ?>. All rights reserved.</p>
    </footer>
    
    <script>
        function editTeacher(teacher) {
            alert('Edit functionality can be implemented with a modal or separate page. Teacher: ' + teacher.username);
        }
    </script>
</body>
</html>
