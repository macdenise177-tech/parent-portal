<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

requireAdmin();

$students = getAllStudents();
$parents = getAllParents();
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $parentId = $_POST['parent_id'] ?? '';
    $studentId = $_POST['student_id'] ?: null;
    $title = $_POST['title'] ?? '';
    $message = $_POST['message'] ?? '';
    $type = $_POST['type'] ?? 'general';
    
    if (empty($parentId) || empty($title) || empty($message)) {
        $error = 'Please fill in all required fields';
    } else {
        if ($parentId === 'all') {
            // Send to all parents
            $sentCount = 0;
            foreach ($parents as $parent) {
                if (sendNotification($parent['id'], $studentId, $title, $message, $type, getCurrentUserId())) {
                    $sentCount++;
                }
            }
            $success = "Notification sent to $sentCount parents";
        } else {
            if (sendNotification($parentId, $studentId, $title, $message, $type, getCurrentUserId())) {
                $success = 'Notification sent successfully';
            } else {
                $error = 'Failed to send notification';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Send Notifications - School Portal</title>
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
                    <h1 class="page-title">Send Notifications</h1>
                    <p class="page-subtitle">Communicate with parents directly</p>
                </div>
            </div>
            
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Compose Notification</h3>
                </div>
                <div class="card-body">
                    <form method="POST" action="">
                        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1rem;">
                            <div class="form-group">
                                <label class="form-label" for="parent_id">Recipient *</label>
                                <select name="parent_id" id="parent_id" class="form-select" required>
                                    <option value="">Select Parent</option>
                                    <option value="all">All Parents</option>
                                    <?php foreach ($parents as $parent): ?>
                                        <option value="<?php echo $parent['id']; ?>">
                                            <?php echo htmlspecialchars($parent['full_name']); ?> (<?php echo htmlspecialchars($parent['email']); ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label" for="student_id">Related Student (Optional)</label>
                                <select name="student_id" id="student_id" class="form-select">
                                    <option value="">None / General</option>
                                    <?php foreach ($students as $student): ?>
                                        <option value="<?php echo $student['id']; ?>">
                                            <?php echo htmlspecialchars($student['full_name']); ?> (<?php echo htmlspecialchars($student['class']); ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label" for="type">Notification Type *</label>
                                <select name="type" id="type" class="form-select" required>
                                    <option value="general">General</option>
                                    <option value="attendance">Attendance</option>
                                    <option value="conduct">Conduct</option>
                                    <option value="ca_result">CA Result</option>
                                    <option value="semester_result">Semester Result</option>
                                    <option value="disciplinary">Disciplinary</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label" for="title">Title *</label>
                            <input type="text" name="title" id="title" class="form-input" placeholder="Notification title" required>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label" for="message">Message *</label>
                            <textarea name="message" id="message" class="form-textarea" placeholder="Write your message here..." style="min-height: 150px;" required></textarea>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                            </svg>
                            Send Notification
                        </button>
                    </form>
                </div>
            </div>
            
            <!-- Quick Templates -->
            <div class="card mt-4">
                <div class="card-header">
                    <h3 class="card-title">Quick Templates</h3>
                </div>
                <div class="card-body">
                    <div class="flex gap-2" style="flex-wrap: wrap;">
                        <button type="button" class="btn btn-secondary btn-sm" onclick="useTemplate('meeting', 'Parent-Teacher Meeting', 'Dear Parent,\n\nYou are cordially invited to attend the Parent-Teacher Meeting scheduled for [DATE] at [TIME].\n\nPlease make every effort to attend as we will be discussing your child\'s academic progress.\n\nThank you.')">
                            Meeting Invitation
                        </button>
                        <button type="button" class="btn btn-secondary btn-sm" onclick="useTemplate('general', 'Important Announcement', 'Dear Parent,\n\n[Your announcement here]\n\nThank you for your cooperation.\n\nSchool Administration')">
                            Announcement
                        </button>
                        <button type="button" class="btn btn-secondary btn-sm" onclick="useTemplate('attendance', 'Attendance Concern', 'Dear Parent,\n\nWe have noticed that your child has been absent frequently. Regular attendance is crucial for academic success.\n\nPlease contact us to discuss how we can support your child\'s regular attendance.\n\nThank you.')">
                            Attendance Concern
                        </button>
                        <button type="button" class="btn btn-secondary btn-sm" onclick="useTemplate('semester_result', 'Results Available', 'Dear Parent,\n\nWe are pleased to inform you that your child\'s examination results are now available on the portal.\n\nPlease log in to view the detailed results.\n\nThank you.')">
                            Results Ready
                        </button>
                    </div>
                </div>
            </div>
        </main>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function useTemplate(type, title, message) {
            document.getElementById('type').value = type;
            document.getElementById('title').value = title;
            document.getElementById('message').value = message;
        }
    </script>
</body>
</html>
