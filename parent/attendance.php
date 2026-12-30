<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

requireParent();

$parentId = getCurrentUserId();
$students = getStudentsByParent($parentId);

$selectedStudentId = $_GET['student'] ?? ($students[0]['id'] ?? null);
$selectedStudent = null;
$attendance = [];
$stats = null;

foreach ($students as $student) {
    if ($student['id'] == $selectedStudentId) {
        $selectedStudent = $student;
        break;
    }
}

if ($selectedStudent) {
    $attendance = getAttendance($selectedStudent['id'], 50);
    $stats = getAttendanceStats($selectedStudent['id']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance - School Portal</title>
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
                    <h1 class="page-title">Attendance Records</h1>
                    <p class="page-subtitle">View your child's attendance history</p>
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
            
            <?php if ($selectedStudent && $stats): ?>
                <!-- Stats -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon blue">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <div class="stat-content">
                            <h3><?php echo $stats['total']; ?></h3>
                            <p>Total Days</p>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon green">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div class="stat-content">
                            <h3><?php echo $stats['present']; ?></h3>
                            <p>Present</p>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon red">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div class="stat-content">
                            <h3><?php echo $stats['absent']; ?></h3>
                            <p>Absent</p>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon yellow">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div class="stat-content">
                            <h3><?php echo $stats['late']; ?></h3>
                            <p>Late</p>
                        </div>
                    </div>
                </div>
                
                <!-- Attendance Rate -->
                <div class="card mb-4">
                    <div class="card-body">
                        <div class="flex justify-between items-center mb-2">
                            <span class="form-label" style="margin: 0;">Attendance Rate</span>
                            <span style="font-weight: 600;">
                                <?php echo $stats['total'] > 0 ? round(($stats['present'] / $stats['total']) * 100, 1) : 0; ?>%
                            </span>
                        </div>
                        <div class="progress-bar">
                            <?php 
                            $rate = $stats['total'] > 0 ? ($stats['present'] / $stats['total']) * 100 : 0;
                            $color = $rate >= 90 ? 'green' : ($rate >= 75 ? 'yellow' : 'red');
                            ?>
                            <div class="progress-fill <?php echo $color; ?>" style="width: <?php echo $rate; ?>%"></div>
                        </div>
                    </div>
                </div>
                
                <!-- Attendance Table -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Attendance History</h3>
                    </div>
                    <div class="table-container">
                        <?php if (empty($attendance)): ?>
                            <div class="empty-state">
                                <p>No attendance records found</p>
                            </div>
                        <?php else: ?>
                            <table>
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Status</th>
                                        <th>Remarks</th>
                                        <th>Recorded By</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($attendance as $record): ?>
                                        <tr>
                                            <td><?php echo formatDate($record['date']); ?></td>
                                            <td>
                                                <?php 
                                                $statusBadge = match($record['status']) {
                                                    'present' => 'badge-success',
                                                    'absent' => 'badge-danger',
                                                    'late' => 'badge-warning',
                                                    'excused' => 'badge-info',
                                                    default => 'badge-muted'
                                                };
                                                ?>
                                                <span class="badge <?php echo $statusBadge; ?>">
                                                    <?php echo ucfirst($record['status']); ?>
                                                </span>
                                            </td>
                                            <td><?php echo htmlspecialchars($record['remarks'] ?? '-'); ?></td>
                                            <td><?php echo htmlspecialchars($record['recorded_by_name']); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php endif; ?>
                    </div>
                </div>
            <?php else: ?>
                <div class="card">
                    <div class="empty-state">
                        <p>No student selected</p>
                    </div>
                </div>
            <?php endif; ?>
        </main>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
