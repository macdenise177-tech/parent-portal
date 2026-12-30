<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

requireAdmin();

$students = getAllStudents();
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $studentId = $_POST['student_id'] ?? '';
    $summonDate = $_POST['summon_date'] ?? '';
    $reason = $_POST['reason'] ?? '';
    $description = $_POST['description'] ?? '';
    
    if (empty($studentId) || empty($summonDate) || empty($reason)) {
        $error = 'Please fill in all required fields';
    } else {
        if (addDisciplinarySummon($studentId, $summonDate, $reason, $description, getCurrentUserId())) {
            $success = 'Disciplinary summon issued successfully';
            
            // Always notify parent for disciplinary summons
            $student = getStudentById($studentId);
            sendNotification(
                $student['parent_id'],
                $studentId,
                "Disciplinary Council Summon",
                "Your child {$student['full_name']} has been summoned to appear before the Disciplinary Council on " . formatDate($summonDate) . ". Reason: $reason. " . ($description ? "Details: $description" : '') . " Please ensure your attendance.",
                'disciplinary',
                getCurrentUserId()
            );
        } else {
            $error = 'Failed to issue disciplinary summon';
        }
    }
}

// Get all summons
$conn = getConnection();
$result = $conn->query("SELECT ds.*, s.full_name as student_name, s.class, u.full_name as issued_by_name 
                        FROM disciplinary_summons ds 
                        JOIN students s ON ds.student_id = s.id 
                        JOIN users u ON ds.issued_by = u.id 
                        ORDER BY ds.summon_date DESC");
$allSummons = $result->fetch_all(MYSQLI_ASSOC);
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Disciplinary Council - School Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="dashboard-layout">
        <?php include __DIR__ . '../includes/sidebar.php'; ?>
        
        <main class="main-content">
            <div class="page-header">
                <div>
                    <h1 class="page-title">Disciplinary Council</h1>
                    <p class="page-subtitle">Issue summons and manage disciplinary cases</p>
                </div>
            </div>
            
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <div style="display: grid; grid-template-columns: 1fr 1.5fr; gap: 1.5rem;">
                <!-- Issue Summon Form -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Issue New Summon</h3>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="">
                            <div class="form-group">
                                <label class="form-label" for="student_id">Student *</label>
                                <select name="student_id" id="student_id" class="form-select" required>
                                    <option value="">Select Student</option>
                                    <?php foreach ($students as $student): ?>
                                        <option value="<?php echo $student['id']; ?>">
                                            <?php echo htmlspecialchars($student['full_name']); ?> (<?php echo htmlspecialchars($student['class']); ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label" for="summon_date">Summon Date *</label>
                                <input type="date" name="summon_date" id="summon_date" class="form-input" min="<?php echo date('Y-m-d'); ?>" required>
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label" for="reason">Reason *</label>
                                <input type="text" name="reason" id="reason" class="form-input" placeholder="Brief reason for summon" required>
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label" for="description">Detailed Description</label>
                                <textarea name="description" id="description" class="form-textarea" placeholder="Provide more details about the incident..."></textarea>
                            </div>
                            
                            <p style="font-size: 0.75rem; color: var(--muted); margin-bottom: 1rem;">
                                * Parent will be automatically notified when a summon is issued.
                            </p>
                            
                            <button type="submit" class="btn btn-danger" style="width: 100%;">Issue Summon</button>
                        </form>
                    </div>
                </div>
                
                <!-- Summons List -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Recent Summons</h3>
                    </div>
                    <div class="table-container">
                        <?php if (empty($allSummons)): ?>
                            <div class="empty-state">
                                <p>No disciplinary summons issued yet</p>
                            </div>
                        <?php else: ?>
                            <table>
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Student</th>
                                        <th>Reason</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($allSummons as $summon): ?>
                                        <tr>
                                            <td><?php echo formatDate($summon['summon_date']); ?></td>
                                            <td>
                                                <?php echo htmlspecialchars($summon['student_name']); ?>
                                                <br><small style="color: var(--muted);"><?php echo htmlspecialchars($summon['class']); ?></small>
                                            </td>
                                            <td><?php echo htmlspecialchars($summon['reason']); ?></td>
                                            <td>
                                                <?php 
                                                $statusBadge = match($summon['status']) {
                                                    'pending' => 'badge-warning',
                                                    'attended' => 'badge-info',
                                                    'rescheduled' => 'badge-muted',
                                                    'resolved' => 'badge-success',
                                                    default => 'badge-muted'
                                                };
                                                ?>
                                                <span class="badge <?php echo $statusBadge; ?>">
                                                    <?php echo ucfirst($summon['status']); ?>
                                                </span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </main>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
