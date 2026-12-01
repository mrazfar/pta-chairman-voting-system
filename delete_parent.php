<?php
/**
 * Delete Parent
 */

require_once 'config.php';
require_once 'includes/functions.php';

requireLogin();

$parent_id = intval($_GET['id'] ?? 0);

if ($parent_id <= 0) {
    die('Invalid parent ID');
}

try {
    // Delete will cascade due to foreign key constraints
    $stmt = $pdo->prepare('DELETE FROM parents WHERE id = ?');
    $stmt->execute([$parent_id]);
    
    header('Location: list_parents.php?success=Parent deleted successfully');
    exit;
} catch (Exception $e) {
    die('Error deleting parent: ' . $e->getMessage());
}
?>
