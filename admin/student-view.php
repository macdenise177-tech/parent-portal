<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

requireAdmin();

$studentId = $_GET['id'] ?? null;

if (!$studentId) {
    header('Location: ../admin/students.php');
    exit;
}

$student = getStudentById($studentId);

if (!$student) {
    header('Location: ../admin/students.php');
    exit;
}

$attendanceStats = getAttendanceStats($studentId);
$recentAttendance = getAttendance($studentId, 10);
$recentConduct = getConduct($studentId, 10);
$caResults = getCAResults($studentId);
$semesterResults = getSemesterResults($studentId);
$summons = getDisciplinarySummons($studentId);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($student['full_name']); ?> - School Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="dashboard-layout">
        <?php include __DIR__ . '/includes/sidebar.php'; ?>
        
        <main class="main-content">
            <div class="page-header">
                <div>
                    <a href="../admin/students.php" style="color: var(--muted); font-size: 0.875rem; display: flex; align-items: center; gap: 0.25rem; margin-bottom: 0.5rem;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                        </svg>
                        Back to Students
                    </a>
                    <h1 class="page-title"><?php echo htmlspecialchars($student['full_name']); ?></h1>
                    <p class="page-subtitle">Student ID: <?php echo htmlspecialchars($student['student_id']); ?> | Class: <?php echo htmlspecialchars($student['class']); ?></p>
                </div>
            </div>
            
            <!-- Student Info Card -->
            <div class="card mb-4">
                <div class="card-body">
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem;">
                        <div>
                            <p style="color: var(--muted); font-size: 0.75rem; text-transform: uppercase;">Gender</p>
                            <p style="font-weight: 500;"><?php echo ucfirst($student['gender']); ?></p>
                        </div>
                        <div>
                            <p style="color: var(--muted); font-size: 0.75rem; text-transform: uppercase;">Date of Birth</p>
                            <p style="font-weight: 500;"><?php echo $student['date_of_birth'] ? formatDate($student['date_of_birth']) : 'N/A'; ?></p>
                        </div>
                        <div>
                            <p style="color: var(--muted); font-size: 0.75rem; text-transform: uppercase;">Parent Name</p>
                            <p style="font-weight: 500;"><?php echo htmlspecialchars($student['parent_name']); ?></p>
                        </div>
                        <div>
                            <p style="color: var(--muted); font-size: 0.75rem; text-transform: uppercase;">Parent Email</p>
                            <p style="font-weight: 500;"><?php echo htmlspecialchars($student['parent_email']); ?></p>
                        </div>
                        <div>
                            <p style="color: var(--muted); font-size: 0.75rem; text-transform: uppercase;">Parent Phone</p>
                            <p style="font-weight: 500;"><?php echo htmlspecialchars($student['parent_phone'] ?? 'N/A'); ?></p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Attendance Stats -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon green">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div class="stat-content">
                        <h3><?php echo $attendanceStats ? $attendanceStats['present'] : 0; ?></h3>
                        <p>Days Present</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon red">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div class="stat-content">
                        <h3><?php echo $attendanceStats ? $attendanceStats['absent'] : 0; ?></h3>
                        <p>Days Absent</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon yellow">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div class="stat-content">
                        <h3><?php echo $attendanceStats ? $attendanceStats['late'] : 0; ?></h3>
                        <p>Days Late</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon blue">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                    </div>
                    <div class="stat-content">
                        <h3><?php echo $attendanceStats ? round(($attendanceStats['present'] / max($attendanceStats['total'], 1)) * 100) : 0; ?>%</h3>
                        <p>Attendance Rate</p>
                    </div>
                </div>
            </div>
            
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 1.5rem;">
                <!-- Recent Attendance -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Recent Attendance</h3>
                    </div>
                    <div class="table-container">
                        <?php if (empty($recentAttendance)): ?>
                            <div class="empty-state"><p>No attendance records</p></div>
                        <?php else: ?>
                            <table>
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Status</th>
                                        <th>Remarks</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recentAttendance as $record): ?>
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
                                                <span class="badge <?php echo $statusBadge; ?>"><?php echo ucfirst($record['status']); ?></span>
                                            </td>
                                            <td><?php echo htmlspecialchars($record['remarks'] ?? '-'); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Recent Conduct -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Recent Conduct</h3>
                    </div>
                    <div class="table-container">
                        <?php if (empty($recentConduct)): ?>
                            <div class="empty-state"><p>No conduct records</p></div>
                        <?php else: ?>
                            <table>
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Conduct</th>
                                        <th>Note</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recentConduct as $conduct): ?>
                                        <tr>
                                            <td><?php echo formatDate($conduct['date']); ?></td>
                                            <td>
                                                <?php 
                                                $conductBadge = match($conduct['conduct_type']) {
                                                    'excellent' => 'badge-success',
                                                    'good' => 'badge-info',
                                                    'satisfactory' => 'badge-muted',
                                                    'needs_improvement' => 'badge-warning',
                                                    'poor' => 'badge-danger',
                                                    default => 'badge-muted'
                                                };
                                                ?>
                                                <span class="badge <?php echo $conductBadge; ?>"><?php echo ucfirst(str_replace('_', ' ', $conduct['conduct_type'])); ?></span>
                                            </td>
                                            <td><?php echo htmlspecialchars(substr($conduct['description'] ?? '-', 0, 30)); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <!-- Disciplinary Summons -->
            <?php if (!empty($summons)): ?>
                <div class="card mt-4">
                    <div class="card-header">
                        <h3 class="card-title">Disciplinary Records</h3>
                    </div>
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Reason</th>
                                    <th>Status</th>
                                    <th>Outcome</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($summons as $summon): ?>
                                    <tr>
                                        <td><?php echo formatDate($summon['summon_date']); ?></td>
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
                                            <span class="badge <?php echo $statusBadge; ?>"><?php echo ucfirst($summon['status']); ?></span>
                                        </td>
                                        <td><?php echo htmlspecialchars($summon['outcome'] ?? 'Pending'); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php endif; ?>
        </main>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
