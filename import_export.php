<?php
/**
 * CSV Import/Export
 */

require_once 'config.php';
require_once 'includes/functions.php';

requireLogin();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action']) && $_POST['action'] === 'export') {
        // Export CSV
        $csv = exportParentsToCSV($pdo);
        
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="parents_' . date('Y-m-d_H-i-s') . '.csv"');
        echo $csv;
        exit;
    }
    
    if (isset($_POST['action']) && $_POST['action'] === 'import' && isset($_FILES['csv_file'])) {
        // Import CSV
        $result = importParentsFromCSV($_FILES['csv_file'], $pdo);
        
        if ($result['success']) {
            $success = "Imported {$result['imported']} parents successfully!";
            if (!empty($result['errors'])) {
                $success .= " Errors: " . implode("; ", $result['errors']);
            }
        } else {
            $error = $result['message'];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Import/Export - <?php echo APP_NAME; ?></title>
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
            <h2 style="margin-bottom: 30px; color: #1e40af;">📁 Import/Export Parents Data</h2>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
                <!-- Export Section -->
                <div class="card">
                    <div class="card-header">📥 Export to CSV</div>
                    <div class="card-body">
                        <p style="margin-bottom: 15px; color: #6b7280;">
                            Download all parents data as a CSV file for backup or analysis.
                        </p>
                        <form method="POST" action="">
                            <input type="hidden" name="action" value="export">
                            <button type="submit" class="btn btn-success" style="width: 100%;">
                                Download CSV
                            </button>
                        </form>
                    </div>
                </div>
                
                <!-- Import Section -->
                <div class="card">
                    <div class="card-header">📤 Import from CSV</div>
                    <div class="card-body">
                        <p style="margin-bottom: 15px; color: #6b7280;">
                            Upload a CSV file to add multiple parents at once.
                        </p>
                        <form method="POST" action="" enctype="multipart/form-data">
                            <input type="hidden" name="action" value="import">
                            <div class="form-group">
                                <label for="csv_file">Select CSV File</label>
                                <input 
                                    type="file" 
                                    id="csv_file" 
                                    name="csv_file" 
                                    accept=".csv"
                                    required
                                    style="padding: 8px; border: 1px dashed #1e40af; cursor: pointer;"
                                >
                                <small style="display: block; margin-top: 8px; color: #6b7280;">
                                    Format: Name, Sex, Age, Contact, Job Title, Industry
                                </small>
                            </div>
                            <button type="submit" class="btn btn-success" style="width: 100%;">
                                Import CSV
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            
            <!-- Instructions -->
            <div class="card" style="margin-top: 30px;">
                <div class="card-header">📋 CSV Format Guide</div>
                <div class="card-body">
                    <p style="margin-bottom: 15px;">For importing, use the following CSV format:</p>
                    <pre style="background-color: #f3f4f6; padding: 15px; border-radius: 4px; overflow-x: auto;">
Name,Sex,Age,Contact,Job Title,Industry
John Doe,Male,40,(123) 456-7890,Manager,Technology
Jane Smith,Female,38,(098) 765-4321,Director,Finance
                    </pre>
                    <p style="color: #6b7280; margin-top: 15px;">
                        <strong>Note:</strong> 
                        <ul style="margin-top: 10px; margin-left: 20px;">
                            <li>Age must be between 18 and 100</li>
                            <li>Contact must be a valid phone number (10-15 digits)</li>
                            <li>Existing parents will not be duplicated</li>
                            <li>Children and volunteer data are not included in CSV</li>
                        </ul>
                    </p>
                </div>
            </div>
        </div>
    </main>
    
    <footer>
        <p>&copy; <?php echo date('Y'); ?> <?php echo APP_NAME; ?>. All rights reserved.</p>
    </footer>
</body>
</html>
