<?php
// Freelance Platform Registration & Job Application Tracker
session_start();

// Database connection (using CourierPro's database)
require_once '../config/database.php';
$db = new Database();
$pdo = $db->connect();

// Create tables if they don't exist
$createTables = "
CREATE TABLE IF NOT EXISTS freelance_platforms (
    id INT AUTO_INCREMENT PRIMARY KEY,
    platform_name VARCHAR(100) NOT NULL,
    website_url VARCHAR(255) NOT NULL,
    registration_status ENUM('pending', 'registered', 'approved', 'rejected') DEFAULT 'pending',
    profile_completion INT DEFAULT 0,
    registration_date DATETIME,
    notes TEXT,
    priority_level INT DEFAULT 1
);

CREATE TABLE IF NOT EXISTS job_applications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    platform_id INT,
    job_title VARCHAR(255) NOT NULL,
    client_name VARCHAR(100),
    budget_range VARCHAR(50),
    application_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    status ENUM('applied', 'viewed', 'interview', 'hired', 'rejected') DEFAULT 'applied',
    proposal_text TEXT,
    response_received BOOLEAN DEFAULT FALSE,
    project_url VARCHAR(255),
    notes TEXT,
    FOREIGN KEY (platform_id) REFERENCES freelance_platforms(id)
);

CREATE TABLE IF NOT EXISTS income_tracking (
    id INT AUTO_INCREMENT PRIMARY KEY,
    platform_id INT,
    project_title VARCHAR(255),
    client_name VARCHAR(100),
    amount_earned DECIMAL(10,2),
    payment_date DATE,
    project_start_date DATE,
    project_end_date DATE,
    hours_worked INT,
    hourly_rate DECIMAL(8,2),
    payment_status ENUM('pending', 'paid', 'disputed') DEFAULT 'pending',
    FOREIGN KEY (platform_id) REFERENCES freelance_platforms(id)
);
";

try {
    $pdo->exec($createTables);
} catch(PDOException $e) {
    // Tables might already exist
}

// Insert default platforms if table is empty
$checkPlatforms = $pdo->query("SELECT COUNT(*) FROM freelance_platforms")->fetchColumn();
if ($checkPlatforms == 0) {
    $platforms = [
        ['Upwork', 'https://upwork.com', 1],
        ['Fiverr', 'https://fiverr.com', 1],
        ['RemoteOK', 'https://remoteok.io', 1],
        ['Freelancer', 'https://freelancer.com', 2],
        ['AngelList', 'https://angel.co', 2],
        ['Toptal', 'https://toptal.com', 3],
        ['Stack Overflow Jobs', 'https://stackoverflow.com/jobs', 2],
        ['GitHub Jobs', 'https://jobs.github.com', 2],
        ['Remote.co', 'https://remote.co', 2],
        ['We Work Remotely', 'https://weworkremotely.com', 2],
        ['Guru', 'https://guru.com', 3],
        ['FlexJobs', 'https://flexjobs.com', 3]
    ];
    
    $stmt = $pdo->prepare("INSERT INTO freelance_platforms (platform_name, website_url, priority_level) VALUES (?, ?, ?)");
    foreach ($platforms as $platform) {
        $stmt->execute($platform);
    }
}

// Handle form submissions
if ($_POST) {
    if (isset($_POST['update_platform'])) {
        $stmt = $pdo->prepare("UPDATE freelance_platforms SET registration_status = ?, profile_completion = ?, registration_date = ?, notes = ? WHERE id = ?");
        $stmt->execute([
            $_POST['status'],
            $_POST['completion'],
            $_POST['reg_date'] ?: null,
            $_POST['notes'],
            $_POST['platform_id']
        ]);
    }
    
    if (isset($_POST['add_application'])) {
        $stmt = $pdo->prepare("INSERT INTO job_applications (platform_id, job_title, client_name, budget_range, proposal_text, project_url, notes) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $_POST['platform_id'],
            $_POST['job_title'],
            $_POST['client_name'],
            $_POST['budget_range'],
            $_POST['proposal_text'],
            $_POST['project_url'],
            $_POST['notes']
        ]);
    }
    
    if (isset($_POST['add_income'])) {
        $stmt = $pdo->prepare("INSERT INTO income_tracking (platform_id, project_title, client_name, amount_earned, payment_date, project_start_date, project_end_date, hours_worked, hourly_rate, payment_status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $_POST['platform_id'],
            $_POST['project_title'],
            $_POST['client_name'],
            $_POST['amount_earned'],
            $_POST['payment_date'],
            $_POST['project_start_date'],
            $_POST['project_end_date'],
            $_POST['hours_worked'],
            $_POST['hourly_rate'],
            $_POST['payment_status']
        ]);
    }
    
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}

// Fetch data
$platforms = $pdo->query("SELECT * FROM freelance_platforms ORDER BY priority_level, platform_name")->fetchAll();
$applications = $pdo->query("
    SELECT ja.*, fp.platform_name 
    FROM job_applications ja 
    JOIN freelance_platforms fp ON ja.platform_id = fp.id 
    ORDER BY ja.application_date DESC 
    LIMIT 10
")->fetchAll();
$income = $pdo->query("
    SELECT it.*, fp.platform_name 
    FROM income_tracking it 
    JOIN freelance_platforms fp ON it.platform_id = fp.id 
    ORDER BY it.payment_date DESC
")->fetchAll();

// Calculate stats
$totalApplications = $pdo->query("SELECT COUNT(*) FROM job_applications")->fetchColumn();
$totalIncome = $pdo->query("SELECT SUM(amount_earned) FROM income_tracking WHERE payment_status = 'paid'")->fetchColumn() ?: 0;
$activeProjects = $pdo->query("SELECT COUNT(*) FROM job_applications WHERE status = 'hired'")->fetchColumn();
$registeredPlatforms = $pdo->query("SELECT COUNT(*) FROM freelance_platforms WHERE registration_status IN ('registered', 'approved')")->fetchColumn();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Freelance Tracker - Registration & Job Applications</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .priority-1 { border-left: 4px solid #dc3545; }
        .priority-2 { border-left: 4px solid #ffc107; }
        .priority-3 { border-left: 4px solid #28a745; }
        .stat-card { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; }
    </style>
</head>
<body>
    <div class="container-fluid mt-3">
        <h1>🚀 Freelance Platform Tracker</h1>
        
        <!-- Stats Dashboard -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card stat-card">
                    <div class="card-body text-center">
                        <h3><?= $registeredPlatforms ?></h3>
                        <p>Platforms Registered</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card">
                    <div class="card-body text-center">
                        <h3><?= $totalApplications ?></h3>
                        <p>Total Applications</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card">
                    <div class="card-body text-center">
                        <h3><?= $activeProjects ?></h3>
                        <p>Active Projects</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card">
                    <div class="card-body text-center">
                        <h3>$<?= number_format($totalIncome, 2) ?></h3>
                        <p>Total Earned</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Platform Registration Status -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5>📋 Platform Registration Status</h5>
                    </div>
                    <div class="card-body" style="max-height: 400px; overflow-y: auto;">
                        <?php foreach ($platforms as $platform): ?>
                        <div class="card mb-2 priority-<?= $platform['priority_level'] ?>">
                            <div class="card-body p-2">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <strong><?= $platform['platform_name'] ?></strong>
                                        <br><small><a href="<?= $platform['website_url'] ?>" target="_blank"><?= $platform['website_url'] ?></a></small>
                                    </div>
                                    <div class="text-end">
                                        <span class="badge bg-<?= 
                                            $platform['registration_status'] == 'approved' ? 'success' : 
                                            ($platform['registration_status'] == 'registered' ? 'primary' : 
                                            ($platform['registration_status'] == 'rejected' ? 'danger' : 'secondary'))
                                        ?>"><?= ucfirst($platform['registration_status']) ?></span>
                                        <br><small><?= $platform['profile_completion'] ?>% Complete</small>
                                    </div>
                                </div>
                                
                                <!-- Quick Update Form -->
                                <form method="POST" class="mt-2">
                                    <input type="hidden" name="platform_id" value="<?= $platform['id'] ?>">
                                    <div class="row g-1">
                                        <div class="col-3">
                                            <select name="status" class="form-select form-select-sm">
                                                <option value="pending" <?= $platform['registration_status'] == 'pending' ? 'selected' : '' ?>>Pending</option>
                                                <option value="registered" <?= $platform['registration_status'] == 'registered' ? 'selected' : '' ?>>Registered</option>
                                                <option value="approved" <?= $platform['registration_status'] == 'approved' ? 'selected' : '' ?>>Approved</option>
                                                <option value="rejected" <?= $platform['registration_status'] == 'rejected' ? 'selected' : '' ?>>Rejected</option>
                                            </select>
                                        </div>
                                        <div class="col-2">
                                            <input type="number" name="completion" class="form-control form-control-sm" placeholder="%" value="<?= $platform['profile_completion'] ?>" min="0" max="100">
                                        </div>
                                        <div class="col-3">
                                            <input type="date" name="reg_date" class="form-control form-control-sm" value="<?= $platform['registration_date'] ? date('Y-m-d', strtotime($platform['registration_date'])) : '' ?>">
                                        </div>
                                        <div class="col-3">
                                            <input type="text" name="notes" class="form-control form-control-sm" placeholder="Notes" value="<?= $platform['notes'] ?>">
                                        </div>
                                        <div class="col-1">
                                            <button type="submit" name="update_platform" class="btn btn-sm btn-primary">✓</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Recent Applications -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5>📝 Recent Job Applications</h5>
                    </div>
                    <div class="card-body" style="max-height: 400px; overflow-y: auto;">
                        <?php foreach ($applications as $app): ?>
                        <div class="card mb-2">
                            <div class="card-body p-2">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <strong><?= $app['job_title'] ?></strong>
                                        <br><small><?= $app['platform_name'] ?> • <?= $app['client_name'] ?></small>
                                        <br><small><?= $app['budget_range'] ?></small>
                                    </div>
                                    <div class="text-end">
                                        <span class="badge bg-<?= 
                                            $app['status'] == 'hired' ? 'success' : 
                                            ($app['status'] == 'interview' ? 'warning' : 
                                            ($app['status'] == 'rejected' ? 'danger' : 'secondary'))
                                        ?>"><?= ucfirst($app['status']) ?></span>
                                        <br><small><?= date('M j', strtotime($app['application_date'])) ?></small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                        
                        <!-- Add New Application -->
                        <div class="card border-dashed">
                            <div class="card-body p-2">
                                <button class="btn btn-sm btn-outline-primary w-100" data-bs-toggle="collapse" data-bs-target="#addApp">+ Add Application</button>
                                <div class="collapse mt-2" id="addApp">
                                    <form method="POST">
                                        <select name="platform_id" class="form-select form-select-sm mb-1" required>
                                            <option value="">Select Platform</option>
                                            <?php foreach ($platforms as $p): ?>
                                            <option value="<?= $p['id'] ?>"><?= $p['platform_name'] ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                        <input type="text" name="job_title" class="form-control form-control-sm mb-1" placeholder="Job Title" required>
                                        <input type="text" name="client_name" class="form-control form-control-sm mb-1" placeholder="Client Name">
                                        <input type="text" name="budget_range" class="form-control form-control-sm mb-1" placeholder="Budget Range">
                                        <input type="url" name="project_url" class="form-control form-control-sm mb-1" placeholder="Project URL">
                                        <textarea name="proposal_text" class="form-control form-control-sm mb-1" rows="2" placeholder="Proposal summary"></textarea>
                                        <button type="submit" name="add_application" class="btn btn-sm btn-success">Add Application</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Income Tracking -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between">
                        <h5>💰 Income Tracking</h5>
                        <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#incomeModal">+ Add Income</button>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Platform</th>
                                        <th>Project</th>
                                        <th>Client</th>
                                        <th>Amount</th>
                                        <th>Hours</th>
                                        <th>Rate</th>
                                        <th>Payment Date</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($income as $inc): ?>
                                    <tr>
                                        <td><?= $inc['platform_name'] ?></td>
                                        <td><?= $inc['project_title'] ?></td>
                                        <td><?= $inc['client_name'] ?></td>
                                        <td>$<?= number_format($inc['amount_earned'], 2) ?></td>
                                        <td><?= $inc['hours_worked'] ?>h</td>
                                        <td>$<?= number_format($inc['hourly_rate'], 2) ?>/hr</td>
                                        <td><?= $inc['payment_date'] ? date('M j, Y', strtotime($inc['payment_date'])) : '-' ?></td>
                                        <td><span class="badge bg-<?= $inc['payment_status'] == 'paid' ? 'success' : ($inc['payment_status'] == 'disputed' ? 'danger' : 'warning') ?>"><?= ucfirst($inc['payment_status']) ?></span></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Income Modal -->
    <div class="modal fade" id="incomeModal">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST">
                    <div class="modal-header">
                        <h5>Add Income Record</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <select name="platform_id" class="form-select mb-2" required>
                            <option value="">Select Platform</option>
                            <?php foreach ($platforms as $p): ?>
                            <option value="<?= $p['id'] ?>"><?= $p['platform_name'] ?></option>
                            <?php endforeach; ?>
                        </select>
                        <input type="text" name="project_title" class="form-control mb-2" placeholder="Project Title" required>
                        <input type="text" name="client_name" class="form-control mb-2" placeholder="Client Name">
                        <input type="number" name="amount_earned" class="form-control mb-2" placeholder="Amount Earned" step="0.01" required>
                        <input type="number" name="hours_worked" class="form-control mb-2" placeholder="Hours Worked">
                        <input type="number" name="hourly_rate" class="form-control mb-2" placeholder="Hourly Rate" step="0.01">
                        <input type="date" name="project_start_date" class="form-control mb-2" placeholder="Start Date">
                        <input type="date" name="project_end_date" class="form-control mb-2" placeholder="End Date">
                        <input type="date" name="payment_date" class="form-control mb-2" placeholder="Payment Date">
                        <select name="payment_status" class="form-select mb-2">
                            <option value="pending">Pending</option>
                            <option value="paid">Paid</option>
                            <option value="disputed">Disputed</option>
                        </select>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" name="add_income" class="btn btn-success">Add Income</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>