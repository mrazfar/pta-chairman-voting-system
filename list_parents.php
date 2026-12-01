<?php
/**
 * List All Parents
 */

require_once 'config.php';
require_once 'includes/functions.php';

requireLogin();

// Fetch all parents
$stmt = $pdo->query('
    SELECT p.*, 
        (SELECT COUNT(*) FROM parent_kids WHERE parent_id = p.id) as kids_count,
        (SELECT COUNT(*) FROM parent_volunteers WHERE parent_id = p.id) as vol_count,
        (SELECT COUNT(*) FROM votes WHERE parent_id = p.id) as vote_count
    FROM parents p
    ORDER BY p.name ASC
');
$parents = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Parents List - <?php echo APP_NAME; ?></title>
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
                    <li><a href="import_export.php">Import/Export</a></li>
                    <li><a href="logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
    </header>
    
    <main>
        <div class="container">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
                <h2 style="color: #1e40af; margin: 0;">Parents Database</h2>
                <a href="add_parent.php" class="btn btn-success">+ Add New Parent</a>
            </div>
            
            <div class="form-group" style="max-width: 300px; margin-bottom: 20px;">
                <input type="text" id="search-input" onkeyup="filterTable('search-input', 'parents-table')" placeholder="Search by name, job title, or industry...">
            </div>
            
            <div class="card">
                <table id="parents-table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Sex</th>
                            <th>Age</th>
                            <th>Contact</th>
                            <th>Job Title</th>
                            <th>Industry</th>
                            <th>Kids</th>
                            <th>Volunteer</th>
                            <th>Votes</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($parents as $parent): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($parent['name']); ?></td>
                                <td><?php echo $parent['sex']; ?></td>
                                <td><?php echo $parent['age']; ?></td>
                                <td><?php echo htmlspecialchars($parent['contact']); ?></td>
                                <td><?php echo htmlspecialchars($parent['job_title'] ?? '-'); ?></td>
                                <td><?php echo htmlspecialchars($parent['industry'] ?? '-'); ?></td>
                                <td style="text-align: center;"><?php echo $parent['kids_count']; ?></td>
                                <td style="text-align: center;"><?php echo $parent['vol_count']; ?></td>
                                <td style="text-align: center;"><?php echo $parent['vote_count']; ?></td>
                                <td>
                                    <div style="display: flex; gap: 5px;">
                                        <a href="view_parent.php?id=<?php echo $parent['id']; ?>" class="btn" style="padding: 5px 10px; font-size: 12px;">View</a>
                                        <a href="edit_parent.php?id=<?php echo $parent['id']; ?>" class="btn btn-secondary" style="padding: 5px 10px; font-size: 12px;">Edit</a>
                                        <a href="delete_parent.php?id=<?php echo $parent['id']; ?>" class="btn btn-danger" style="padding: 5px 10px; font-size: 12px;" onclick="return confirm('Delete this parent?');">Delete</a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <div style="text-align: center; margin-top: 20px; color: #6b7280;">
                <p>Total Parents: <strong><?php echo count($parents); ?></strong></p>
            </div>
        </div>
    </main>
    
    <footer>
        <p>&copy; <?php echo date('Y'); ?> <?php echo APP_NAME; ?>. All rights reserved.</p>
    </footer>
    
    <script src="js/script.js"></script>
</body>
</html>
