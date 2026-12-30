<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

requireParent();

$parentId = getCurrentUserId();
$students = getStudentsByParent($parentId);

$selectedStudentId = $_GET['student'] ?? ($students[0]['id'] ?? null);
$selectedStudent = null;
$summons = [];

foreach ($students as $student) {
    if ($student['id'] == $selectedStudentId) {
        $selectedStudent = $student;
        break;
    }
}

if ($selectedStudent) {
    $summons = getDisciplinarySummons($selectedStudent['id']);
}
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
                    <p class="page-subtitle">View disciplinary summons and outcomes</p>
                </div>
                
                <?php if (count($students) > 1): ?>
                    <select class="form-select" style="width: auto;" onchange="location.href='?student=' + this.value">
                        <?php foreach ($students as $student): ?>
                            <option value="<?php echo $student['id']; ?>" <?php echo ($selectedStudentId == $student['id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($student['full_name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                <?php endif; ?>
            </div>
            
            <?php 
            $pendingSummons = array_filter($summons, fn($s) => $s['status'] === 'pending');
            if (!empty($pendingSummons)): 
            ?>
                <div class="alert alert-warning mb-4">
                    <strong>Action Required:</strong> You have <?php echo count($pendingSummons); ?> pending disciplinary council summon(s). Please attend on the scheduled date(s).
                </div>
            <?php endif; ?>
            
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Summons History</h3>
                </div>
                <div class="table-container">
                    <?php if (empty($summons)): ?>
                        <div class="empty-state">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <h3>No Disciplinary Records</h3>
                            <p>Great news! No disciplinary summons have been issued</p>
                        </div>
                    <?php else: ?>
                        <table>
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Reason</th>
                                    <th>Status</th>
                                    <th>Outcome</th>
                                    <th>Issued By</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($summons as $summon): ?>
                                    <tr>
                                        <td><?php echo formatDate($summon['summon_date']); ?></td>
                                        <td>
                                            <strong><?php echo htmlspecialchars($summon['reason']); ?></strong>
                                            <?php if ($summon['description']): ?>
                                                <br><small style="color: var(--muted);"><?php echo htmlspecialchars($summon['description']); ?></small>
                                            <?php endif; ?>
                                        </td>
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
                                        <td><?php echo htmlspecialchars($summon['outcome'] ?? 'Pending'); ?></td>
                                        <td><?php echo htmlspecialchars($summon['issued_by_name']); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
