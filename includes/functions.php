<?php
/**
 * Utility Functions
 */

require_once __DIR__ . '/db.php';

// Session Management
function startSecureSession() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

function isLoggedIn() {
    startSecureSession();
    return isset($_SESSION['user_id']) && isset($_SESSION['role']);
}

function redirectToLogin() {
    header('Location: ' . APP_URL . '/index.php');
    exit;
}

function requireLogin() {
    if (!isLoggedIn()) {
        redirectToLogin();
    }
}

function requireAdmin() {
    requireLogin();
    if ($_SESSION['role'] != 0) { // 0 = admin
        die('Access Denied: Admin only');
    }
}

function logout() {
    startSecureSession();
    session_destroy();
    redirectToLogin();
}

// Password Security
function hashPassword($password) {
    return password_hash($password, PASSWORD_BCRYPT);
}

function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

// Validation Functions
function validatePhoneNumber($phone) {
    // Remove non-numeric characters
    $clean = preg_replace('/\D/', '', $phone);
    // Check if valid length (typical phone numbers are 10-15 digits)
    return strlen($clean) >= 10 && strlen($clean) <= 15;
}

function formatPhoneNumber($phone) {
    $clean = preg_replace('/\D/', '', $phone);
    if (strlen($clean) == 10) {
        return preg_replace('/(\d{3})(\d{3})(\d{4})/', '($1) $2-$3', $clean);
    } elseif (strlen($clean) >= 11) {
        return preg_replace('/(\d{1,3})(\d{3})(\d{3})(\d{4})/', '+$1 ($2) $3-$4', $clean);
    }
    return $phone;
}

function sanitizeInput($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

// Vote Calculation Functions
function calculateVotePercentage($teacher_id, $parent_id, $pdo) {
    $stmt = $pdo->prepare('
        SELECT AVG(softskills_vote) as avg_softskills, AVG(overall_vote) as avg_overall
        FROM votes
        WHERE parent_id = ?
    ');
    $stmt->execute([$parent_id]);
    $result = $stmt->fetch();
    
    if (!$result || $result['avg_softskills'] === null || $result['avg_overall'] === null) {
        return 0;
    }
    
    $percentage = (($result['avg_softskills'] + $result['avg_overall']) / 2) * 10;
    return round($percentage, 2);
}

function getTopCandidates($pdo, $limit = 10) {
    $stmt = $pdo->prepare('
        SELECT 
            p.id,
            p.name,
            p.sex,
            p.age,
            p.job_title,
            p.industry,
            COUNT(DISTINCT v.teacher_id) as total_votes,
            AVG(v.softskills_vote) as avg_softskills,
            AVG(v.overall_vote) as avg_overall,
            (AVG(v.softskills_vote) + AVG(v.overall_vote)) / 2 * 10 as percentage
        FROM parents p
        LEFT JOIN votes v ON p.id = v.parent_id
        GROUP BY p.id, p.name, p.sex, p.age, p.job_title, p.industry
        ORDER BY percentage DESC, total_votes DESC
        LIMIT ?
    ');
    $stmt->execute([$limit]);
    return $stmt->fetchAll();
}

function checkTeacherVoted($teacher_id, $parent_id, $pdo) {
    $stmt = $pdo->prepare('
        SELECT id FROM votes
        WHERE teacher_id = ? AND parent_id = ?
    ');
    $stmt->execute([$teacher_id, $parent_id]);
    return $stmt->fetch() !== false;
}

// Turnstile Verification
function verifyTurnstile($token) {
    $url = 'https://challenges.cloudflare.com/turnstile/v0/siteverify';
    $data = [
        'secret' => TURNSTILE_SECRET_KEY,
        'response' => $token,
    ];
    
    $options = [
        'http' => [
            'method' => 'POST',
            'header' => 'Content-type: application/x-www-form-urlencoded',
            'content' => http_build_query($data),
        ],
    ];
    
    $context = stream_context_create($options);
    $result = @file_get_contents($url, false, $context);
    
    if ($result === false) {
        return false;
    }
    
    $response = json_decode($result, true);
    return isset($response['success']) && $response['success'] === true;
}

// CSV Functions
function exportParentsToCSV($pdo) {
    $stmt = $pdo->query('
        SELECT 
            p.id,
            p.name,
            p.sex,
            p.age,
            p.contact,
            p.job_title,
            p.industry
        FROM parents p
        ORDER BY p.name
    ');
    
    $parents = $stmt->fetchAll();
    
    $csv = "Name,Sex,Age,Contact,Job Title,Industry,Kids,Volunteer\n";
    
    foreach ($parents as $parent) {
        $kids_stmt = $pdo->prepare('SELECT name, class FROM parent_kids WHERE parent_id = ?');
        $kids_stmt->execute([$parent['id']]);
        $kids = $kids_stmt->fetchAll();
        $kids_str = implode('; ', array_map(fn($k) => $k['name'] . ' (' . $k['class'] . ')', $kids));
        
        $vol_stmt = $pdo->prepare('SELECT school_name, role, duration FROM parent_volunteers WHERE parent_id = ?');
        $vol_stmt->execute([$parent['id']]);
        $volunteers = $vol_stmt->fetchAll();
        $vol_str = implode('; ', array_map(fn($v) => $v['school_name'] . ' - ' . $v['role'] . ' (' . $v['duration'] . ')', $volunteers));
        
        $csv .= implode(',', [
            '"' . str_replace('"', '""', $parent['name']) . '"',
            $parent['sex'],
            $parent['age'],
            $parent['contact'],
            '"' . str_replace('"', '""', $parent['job_title']) . '"',
            '"' . str_replace('"', '""', $parent['industry']) . '"',
            '"' . str_replace('"', '""', $kids_str) . '"',
            '"' . str_replace('"', '""', $vol_str) . '"'
        ]) . "\n";
    }
    
    return $csv;
}

function importParentsFromCSV($file, $pdo) {
    if (!isset($file['tmp_name']) || $file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'message' => 'File upload error'];
    }
    
    $handle = fopen($file['tmp_name'], 'r');
    if (!$handle) {
        return ['success' => false, 'message' => 'Could not open file'];
    }
    
    $header = fgetcsv($handle);
    $imported = 0;
    $errors = [];
    
    while (($row = fgetcsv($handle)) !== false) {
        try {
            if (count($row) < 6) continue;
            
            $name = trim($row[0]);
            $sex = trim($row[1]);
            $age = intval($row[2]);
            $contact = trim($row[3]);
            $job_title = trim($row[4]);
            $industry = trim($row[5]);
            
            if (empty($name) || empty($contact)) {
                $errors[] = "Row skipped: Missing name or contact";
                continue;
            }
            
            $stmt = $pdo->prepare('
                INSERT INTO parents (name, sex, age, contact, job_title, industry)
                VALUES (?, ?, ?, ?, ?, ?)
            ');
            $stmt->execute([$name, $sex, $age, $contact, $job_title, $industry]);
            $imported++;
        } catch (Exception $e) {
            $errors[] = "Row error: " . $e->getMessage();
        }
    }
    
    fclose($handle);
    return [
        'success' => true,
        'imported' => $imported,
        'errors' => $errors
    ];
}
?>
