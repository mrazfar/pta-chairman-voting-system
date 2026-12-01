<?php
/**
 * Dashboard - Main Page after Login
 */

require_once 'config.php';
require_once 'includes/functions.php';

requireLogin();

// Get total parent count
$stmt = $pdo->query('SELECT COUNT(*) as total FROM parents');
$total_parents = $stmt->fetch()['total'];

// Get top candidates with voting percentage
$top_candidates = getTopCandidates($pdo, 10);

$is_admin = $_SESSION['role'] == 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - <?php echo APP_NAME; ?></title>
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
                    <?php if ($is_admin): ?>
                        <li><a href="manage_teachers.php">Manage Teachers</a></li>
                    <?php endif; ?>
                    <li><a href="change_password.php">Change Password</a></li>
                    <li><a href="logout.php">Logout</a></li>
                </ul>
                <div class="user-info">
                    Welcome, <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong>
                    (<?php echo $is_admin ? 'Admin' : 'Teacher'; ?>)
                </div>
            </div>
        </div>
    </header>
    
    <main>
        <div class="container">
            <!-- Statistics -->
            <div class="dashboard-grid">
                <div class="stat-card">
                    <div class="stat-number"><?php echo $total_parents; ?></div>
                    <div class="stat-label">Total Parents in Database</div>
                </div>
                
                <div class="stat-card" style="background: linear-gradient(135deg, #000000, #333333);">
                    <div class="stat-number"><?php echo count($top_candidates); ?></div>
                    <div class="stat-label">Candidates with Votes</div>
                </div>
            </div>
            
            <!-- Scoreboard -->
            <div class="card">
                <div class="card-header">📊 Scoreboard - Top Candidates</div>
                <div class="card-body">
                    <?php if (empty($top_candidates)): ?>
                        <p style="text-align: center; color: #6b7280;">No voting data yet. Start voting to see results!</p>
                    <?php else: ?>
                        <div class="scoreboard">
                            <?php foreach ($top_candidates as $index => $candidate): 
                                $rank = $index + 1;
                                $percentage = isset($candidate['percentage']) ? round($candidate['percentage'], 2) : 0;
                                $total_votes = $candidate['total_votes'] ?: 0;
                            ?>
                                <div class="scoreboard-item">
                                    <div class="scoreboard-rank"><?php echo $rank; ?></div>
                                    <div class="scoreboard-info">
                                        <div class="scoreboard-name">
                                            <?php echo htmlspecialchars($candidate['name']); ?>
                                        </div>
                                        <div class="scoreboard-details">
                                            <?php echo htmlspecialchars($candidate['job_title'] ?? 'N/A'); ?> 
                                            | <?php echo htmlspecialchars($candidate['industry'] ?? 'N/A'); ?>
                                            | Votes: <?php echo $total_votes; ?>
                                        </div>
                                        <div class="progress-bar">
                                            <div class="progress-fill" style="width: <?php echo min($percentage / 100 * 100, 100); ?>%"></div>
                                        </div>
                                    </div>
                                    <div class="scoreboard-percentage">
                                        <?php echo number_format($percentage, 1); ?>%
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Quick Actions -->
            <div class="card">
                <div class="card-header">Quick Actions</div>
                <div class="card-body">
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 10px;">
                        <a href="add_parent.php" class="btn btn-success">➕ Add Parent</a>
                        <a href="list_parents.php" class="btn">📋 View Parents</a>
                        <a href="vote.php" class="btn">🗳️ Vote</a>
                        <a href="import_export.php" class="btn btn-secondary">📁 Import/Export</a>
                        <?php if ($is_admin): ?>
                            <a href="manage_teachers.php" class="btn btn-warning">👥 Manage Teachers</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </main>
    
    <footer>
        <p>&copy; <?php echo date('Y'); ?> <?php echo APP_NAME; ?>. All rights reserved.</p>
    </footer>
</body>
</html>
