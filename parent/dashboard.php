<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

requireParent();

$parentId = getCurrentUserId();
$students = getStudentsByParent($parentId);
$notifications = getNotifications($parentId);
$unreadCount = getUnreadNotificationCount($parentId);

// Get first student's data for quick overview
$selectedStudent = $students[0] ?? null;
$attendanceStats = $selectedStudent ? getAttendanceStats($selectedStudent['id']) : null;
$recentConduct = $selectedStudent ? getConduct($selectedStudent['id'], 5) : [];
$pendingSummons = [];

if ($selectedStudent) {
    $allSummons = getDisciplinarySummons($selectedStudent['id']);
    $pendingSummons = array_filter($allSummons, fn($s) => $s['status'] === 'pending');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Parent Dashboard - School Portal</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Custom Stylesheet -->
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="dashboard-layout">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-logo">
                <h1>Parent-School Portal</h1>
                <span>Parent Dashboard</span>
            </div>
            
            <nav class="sidebar-nav">
                <div class="nav-section">
                    <div class="nav-section-title">Overview</div>
                    <a href="../parent/dashboard.php" class="nav-link active">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                        Dashboard
                    </a>
                    <a href="../parent/notifications.php" class="nav-link">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                        </svg>
                        Notifications
                        <?php if ($unreadCount > 0): ?>
                            <span class="badge badge-danger" style="margin-left: auto;"><?php echo $unreadCount; ?></span>
                        <?php endif; ?>
                    </a>
                </div>
                
                <div class="nav-section">
                    <div class="nav-section-title">Academic</div>
                    <a href="../parent/attendance.php" class="nav-link">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                        </svg>
                        Attendance
                    </a>
                    <a href="../parent/conduct.php" class="nav-link">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                        Conduct
                    </a>
                    <a href="../parent/ca-results.php" class="nav-link">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                        Results
                    </a>
                    <a href="../parent/semester-results.php" class="nav-link">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                       
                    </a>
                </div>
                
                <div class="nav-section">
                    <div class="nav-section-title">Discipline</div>
                    <a href="../parent/disciplinary.php" class="nav-link">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                        Disciplinary Council
                        <?php if (count($pendingSummons) > 0): ?>
                            <span class="badge badge-warning" style="margin-left: auto;"><?php echo count($pendingSummons); ?></span>
                        <?php endif; ?>
                    </a>
                </div>
            </nav>
            
            <div class="user-info">
                <div class="user-avatar">
                    <?php echo strtoupper(substr(getCurrentUserName(), 0, 1)); ?>
                </div>
                <div class="user-details">
                    <h4><?php echo htmlspecialchars(getCurrentUserName()); ?></h4>
                    <p>Parent</p>
                </div>
                <a href="../logout.php" style="margin-left: auto; color: var(--muted);" title="Logout">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                </a>
            </div>
        </aside>
        
        <!-- Main Content -->
        <main class="main-content">
            <div class="page-header">
                <div>
                    <h1 class="page-title">Welcome, <?php echo htmlspecialchars(getCurrentUserName()); ?></h1>
                    <p class="page-subtitle">Monitor your child's academic progress</p>
                </div>
            </div>
            
            <?php if (empty($students)): ?>
                <div class="card">
                    <div class="empty-state">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                        <h3>No Students Linked</h3>
                        <p>No students are linked to your account yet. Please contact the school administration.</p>
                    </div>
                </div>
            <?php else: ?>
                <!-- Student Selector -->
                <?php if (count($students) > 1): ?>
                    <div class="card mb-4">
                        <div class="card-body">
                            <label class="form-label">Select Student</label>
                            <select class="form-select" id="studentSelector" onchange="location.href='?student=' + this.value">
                                <?php foreach ($students as $student): ?>
                                    <option value="<?php echo $student['id']; ?>" <?php echo ($selectedStudent['id'] == $student['id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($student['full_name']); ?> - <?php echo htmlspecialchars($student['class']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                <?php endif; ?>
                
                <!-- Student Info -->
                <div class="card mb-4">
                    <div class="card-body">
                        <div class="flex items-center gap-4">
                            <div class="user-avatar" style="width: 4rem; height: 4rem; font-size: 1.5rem;">
                                <?php echo strtoupper(substr($selectedStudent['full_name'], 0, 1)); ?>
                            </div>
                            <div>
                                <h2 style="font-size: 1.25rem; font-weight: 600;"><?php echo htmlspecialchars($selectedStudent['full_name']); ?></h2>
                                <p style="color: var(--muted);">Student ID: <?php echo htmlspecialchars($selectedStudent['student_id']); ?> | Class: <?php echo htmlspecialchars($selectedStudent['class']); ?></p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Stats Grid -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon blue">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                            </svg>
                        </div>
                        <div class="stat-content">
                            <h3><?php echo $attendanceStats ? round(($attendanceStats['present'] / max($attendanceStats['total'], 1)) * 100) : 0; ?>%</h3>
                            <p>Attendance Rate</p>
                        </div>
                    </div>
                    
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
                </div>
                
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 1.5rem;">
                    <!-- Recent Notifications -->
                    <div class="card">
                        <div class="card-header flex justify-between items-center">
                            <h3 class="card-title">Recent Notifications</h3>
                            <a href="../parent/notifications.php" class="btn btn-sm btn-secondary">View All</a>
                        </div>
                        <div class="card-body" style="padding: 0;">
                            <?php if (empty($notifications)): ?>
                                <div class="empty-state">
                                    <p>No notifications yet</p>
                                </div>
                            <?php else: ?>
                                <?php foreach (array_slice($notifications, 0, 5) as $notification): ?>
                                    <div class="notification-item <?php echo !$notification['is_read'] ? 'unread' : ''; ?>">
                                        <div class="notification-icon stat-icon <?php echo $notification['type'] === 'disciplinary' ? 'red' : ($notification['type'] === 'attendance' ? 'blue' : 'green'); ?>">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                                            </svg>
                                        </div>
                                        <div class="notification-content">
                                            <h4><?php echo htmlspecialchars($notification['title']); ?></h4>
                                            <p><?php echo htmlspecialchars(substr($notification['message'], 0, 100)); ?>...</p>
                                            <span class="notification-time"><?php echo timeAgo($notification['created_at']); ?></span>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <!-- Recent Conduct -->
                    <div class="card">
                        <div class="card-header flex justify-between items-center">
                            <h3 class="card-title">Recent Conduct Records</h3>
                            <a href="../parent/conduct.php" class="btn btn-sm btn-secondary">View All</a>
                        </div>
                        <div class="card-body" style="padding: 0;">
                            <?php if (empty($recentConduct)): ?>
                                <div class="empty-state">
                                    <p>No conduct records yet</p>
                                </div>
                            <?php else: ?>
                                <div class="table-container">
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
                                                        <span class="badge <?php echo $conductBadge; ?>">
                                                            <?php echo ucfirst(str_replace('_', ' ', $conduct['conduct_type'])); ?>
                                                        </span>
                                                    </td>
                                                    <td><?php echo htmlspecialchars(substr($conduct['description'] ?? '-', 0, 30)); ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <!-- Pending Disciplinary Summons Alert -->
                <?php if (!empty($pendingSummons)): ?>
                    <div class="alert alert-warning mt-4">
                        <strong>Important:</strong> You have <?php echo count($pendingSummons); ?> pending disciplinary council summon(s). 
                        <a href="/parent/disciplinary.php" style="text-decoration: underline;">View Details</a>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </main>
    </div>
    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
