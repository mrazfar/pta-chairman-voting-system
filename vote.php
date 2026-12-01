<?php
/**
 * Voting System
 */

require_once 'config.php';
require_once 'includes/functions.php';

requireLogin();

$error = '';
$success = '';
$teacher_id = $_SESSION['user_id'];

// Get all parents
$parents_stmt = $pdo->query('SELECT * FROM parents ORDER BY name ASC');
$parents = $parents_stmt->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $parent_id = intval($_POST['parent_id'] ?? 0);
        $softskills_vote = intval($_POST['softskills_vote'] ?? 0);
        $overall_vote = intval($_POST['overall_vote'] ?? 0);
        
        if ($parent_id <= 0 || $softskills_vote < 1 || $softskills_vote > 10 || $overall_vote < 1 || $overall_vote > 10) {
            throw new Exception('Invalid vote values.');
        }
        
        // Check if parent exists
        $parent_check = $pdo->prepare('SELECT id FROM parents WHERE id = ?');
        $parent_check->execute([$parent_id]);
        if (!$parent_check->fetch()) {
            throw new Exception('Parent not found.');
        }
        
        // Insert or update vote
        $stmt = $pdo->prepare('
            INSERT INTO votes (teacher_id, parent_id, softskills_vote, overall_vote)
            VALUES (?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE
                softskills_vote = VALUES(softskills_vote),
                overall_vote = VALUES(overall_vote),
                updated_at = NOW()
        ');
        $stmt->execute([$teacher_id, $parent_id, $softskills_vote, $overall_vote]);
        
        $success = 'Vote submitted successfully!';
        
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}

// Get teacher's existing votes
$votes_stmt = $pdo->prepare('
    SELECT parent_id, softskills_vote, overall_vote
    FROM votes
    WHERE teacher_id = ?
');
$votes_stmt->execute([$teacher_id]);
$my_votes = [];
foreach ($votes_stmt->fetchAll() as $vote) {
    $my_votes[$vote['parent_id']] = $vote;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vote - <?php echo APP_NAME; ?></title>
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
            <h2 style="margin-bottom: 30px; color: #1e40af;">🗳️ Vote for PTA Chairman Candidate</h2>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <p style="margin-bottom: 30px; color: #6b7280;">
                Rate each candidate from 1 (Less Likely) to 10 (Most Likely) based on their leadership softskills and overall suitability.
            </p>
            
            <?php if (empty($parents)): ?>
                <div class="alert alert-info">No parents in database yet.</div>
            <?php else: ?>
                <div style="display: grid; gap: 20px;">
                    <?php foreach ($parents as $parent): 
                        $parent_id = $parent['id'];
                        $my_vote = $my_votes[$parent_id] ?? null;
                    ?>
                        <div class="vote-card">
                            <div class="vote-card-header">
                                <strong><?php echo htmlspecialchars($parent['name']); ?></strong>
                                <div style="font-size: 12px; color: #6b7280; margin-top: 5px;">
                                    <?php echo htmlspecialchars($parent['job_title'] ?? 'N/A'); ?> 
                                    | <?php echo htmlspecialchars($parent['industry'] ?? 'N/A'); ?>
                                </div>
                            </div>
                            
                            <form method="POST" action="">
                                <input type="hidden" name="parent_id" value="<?php echo $parent_id; ?>">
                                
                                <div class="vote-inputs">
                                    <div class="vote-input-group">
                                        <label for="softskills_<?php echo $parent_id; ?>">
                                            Leadership Softskills (1-10)
                                        </label>
                                        <input 
                                            type="number" 
                                            id="softskills_<?php echo $parent_id; ?>" 
                                            name="softskills_vote" 
                                            min="1" 
                                            max="10" 
                                            value="<?php echo $my_vote['softskills_vote'] ?? ''; ?>"
                                            required
                                        >
                                    </div>
                                    <div class="vote-input-group">
                                        <label for="overall_<?php echo $parent_id; ?>">
                                            Overall Rating (1-10)
                                        </label>
                                        <input 
                                            type="number" 
                                            id="overall_<?php echo $parent_id; ?>" 
                                            name="overall_vote" 
                                            min="1" 
                                            max="10" 
                                            value="<?php echo $my_vote['overall_vote'] ?? ''; ?>"
                                            required
                                        >
                                    </div>
                                </div>
                                
                                <button type="submit" class="btn btn-success" style="width: 100%;">
                                    <?php echo $my_vote ? '✓ Update Vote' : 'Submit Vote'; ?>
                                </button>
                            </form>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </main>
    
    <footer>
        <p>&copy; <?php echo date('Y'); ?> <?php echo APP_NAME; ?>. All rights reserved.</p>
    </footer>
    
    <script src="js/script.js"></script>
</body>
</html>
