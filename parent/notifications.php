<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

requireParent();

$parentId = getCurrentUserId();

// Mark notification as read if requested
if (isset($_GET['mark_read']) && is_numeric($_GET['mark_read'])) {
    markNotificationAsRead($_GET['mark_read'], $parentId);
    header('Location: /parent/notifications.php');
    exit;
}

$notifications = getNotifications($parentId);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifications - School Portal</title>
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
                    <h1 class="page-title">Notifications</h1>
                    <p class="page-subtitle">Messages from the school administration</p>
                </div>
            </div>
            
            <div class="card">
                <div class="card-body" style="padding: 0;">
                    <?php if (empty($notifications)): ?>
                        <div class="empty-state">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                            </svg>
                            <h3>No Notifications</h3>
                            <p>You don't have any notifications yet</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($notifications as $notification): ?>
                            <div class="notification-item <?php echo !$notification['is_read'] ? 'unread' : ''; ?>">
                                <?php 
                                $iconColor = match($notification['type']) {
                                    'attendance' => 'blue',
                                    'conduct' => 'yellow',
                                    'ca_result', 'semester_result' => 'green',
                                    'disciplinary' => 'red',
                                    default => 'blue'
                                };
                                ?>
                                <div class="notification-icon stat-icon <?php echo $iconColor; ?>">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <?php if ($notification['type'] === 'attendance'): ?>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                                        <?php elseif ($notification['type'] === 'disciplinary'): ?>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                        <?php else: ?>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                                        <?php endif; ?>
                                    </svg>
                                </div>
                                <div class="notification-content" style="flex: 1;">
                                    <div class="flex justify-between items-center">
                                        <h4><?php echo htmlspecialchars($notification['title']); ?></h4>
                                        <?php if (!$notification['is_read']): ?>
                                            <a href="?mark_read=<?php echo $notification['id']; ?>" class="btn btn-sm btn-secondary">
                                                Mark as Read
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                    <?php if ($notification['student_name']): ?>
                                        <p style="font-size: 0.75rem; color: var(--primary); margin-bottom: 0.25rem;">
                                            Student: <?php echo htmlspecialchars($notification['student_name']); ?>
                                        </p>
                                    <?php endif; ?>
                                    <p><?php echo nl2br(htmlspecialchars($notification['message'])); ?></p>
                                    <div class="flex justify-between items-center mt-2">
                                        <span class="notification-time"><?php echo timeAgo($notification['created_at']); ?></span>
                                        <span class="badge badge-muted"><?php echo ucfirst(str_replace('_', ' ', $notification['type'])); ?></span>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
