<?php
/**
 * View Parent Details
 */

require_once 'config.php';
require_once 'includes/functions.php';

requireLogin();

$parent_id = intval($_GET['id'] ?? 0);

if ($parent_id <= 0) {
    die('Invalid parent ID');
}

$stmt = $pdo->prepare('SELECT * FROM parents WHERE id = ?');
$stmt->execute([$parent_id]);
$parent = $stmt->fetch();

if (!$parent) {
    die('Parent not found');
}

// Fetch kids
$kids_stmt = $pdo->prepare('SELECT * FROM parent_kids WHERE parent_id = ?');
$kids_stmt->execute([$parent_id]);
$kids = $kids_stmt->fetchAll();

// Fetch volunteers
$vol_stmt = $pdo->prepare('SELECT * FROM parent_volunteers WHERE parent_id = ?');
$vol_stmt->execute([$parent_id]);
$volunteers = $vol_stmt->fetchAll();

// Fetch votes
$votes_stmt = $pdo->prepare('
    SELECT AVG(softskills_vote) as avg_softskills, AVG(overall_vote) as avg_overall, COUNT(*) as total_votes
    FROM votes
    WHERE parent_id = ?
');
$votes_stmt->execute([$parent_id]);
$votes = $votes_stmt->fetch();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Parent - <?php echo APP_NAME; ?></title>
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
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
                <h2 style="color: #1e40af; margin: 0;"><?php echo htmlspecialchars($parent['name']); ?></h2>
                <div style="display: flex; gap: 10px;">
                    <a href="edit_parent.php?id=<?php echo $parent['id']; ?>" class="btn btn-secondary">Edit</a>
                    <a href="list_parents.php" class="btn">Back to List</a>
                </div>
            </div>
            
            <!-- Basic Information -->
            <div class="card">
                <div class="card-header">Basic Information</div>
                <div class="card-body">
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px;">
                        <div>
                            <strong>Name:</strong><br><?php echo htmlspecialchars($parent['name']); ?>
                        </div>
                        <div>
                            <strong>Sex:</strong><br><?php echo $parent['sex']; ?>
                        </div>
                        <div>
                            <strong>Age:</strong><br><?php echo $parent['age']; ?> years old
                        </div>
                        <div>
                            <strong>Contact:</strong><br><?php echo htmlspecialchars($parent['contact']); ?>
                        </div>
                        <div>
                            <strong>Job Title:</strong><br><?php echo htmlspecialchars($parent['job_title'] ?? 'N/A'); ?>
                        </div>
                        <div>
                            <strong>Industry:</strong><br><?php echo htmlspecialchars($parent['industry'] ?? 'N/A'); ?>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Children -->
            <div class="card">
                <div class="card-header">Children in School</div>
                <div class="card-body">
                    <?php if (empty($kids)): ?>
                        <p style="color: #6b7280;">No children recorded.</p>
                    <?php else: ?>
                        <table>
                            <thead>
                                <tr>
                                    <th>Child Name</th>
                                    <th>Class</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($kids as $kid): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($kid['name']); ?></td>
                                        <td><?php echo htmlspecialchars($kid['class']); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Volunteer Experience -->
            <div class="card">
                <div class="card-header">Volunteer Experience</div>
                <div class="card-body">
                    <?php if (empty($volunteers)): ?>
                        <p style="color: #6b7280;">No volunteer experience recorded.</p>
                    <?php else: ?>
                        <table>
                            <thead>
                                <tr>
                                    <th>School</th>
                                    <th>Role</th>
                                    <th>Duration</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($volunteers as $vol): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($vol['school_name']); ?></td>
                                        <td><?php echo htmlspecialchars($vol['role']); ?></td>
                                        <td><?php echo htmlspecialchars($vol['duration'] ?? 'N/A'); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Voting Statistics -->
            <div class="card">
                <div class="card-header">Voting Statistics</div>
                <div class="card-body">
                    <?php if ($votes['total_votes'] == 0): ?>
                        <p style="color: #6b7280;">No votes yet.</p>
                    <?php else: ?>
                        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 20px;">
                            <div>
                                <strong>Total Votes:</strong><br><?php echo $votes['total_votes']; ?>
                            </div>
                            <div>
                                <strong>Avg. Softskills Vote:</strong><br><?php echo number_format($votes['avg_softskills'], 2); ?>/10
                            </div>
                            <div>
                                <strong>Avg. Overall Vote:</strong><br><?php echo number_format($votes['avg_overall'], 2); ?>/10
                            </div>
                            <div>
                                <strong>Overall Percentage:</strong><br>
                                <?php 
                                    $percentage = (($votes['avg_softskills'] + $votes['avg_overall']) / 2) * 10;
                                    echo number_format($percentage, 2); ?>%
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </main>
    
    <footer>
        <p>&copy; <?php echo date('Y'); ?> <?php echo APP_NAME; ?>. All rights reserved.</p>
    </footer>
</body>
</html>
