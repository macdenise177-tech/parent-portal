<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

requireParent();

$parentId = getCurrentUserId();
$students = getStudentsByParent($parentId);
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $message = trim($_POST['message'] ?? '');
    $studentId = $_POST['student_id'] ?: null;

    if (empty($title) || empty($message)) {
        $error = 'Please fill in all required fields.';
    } else {
        if (addParentFeedback($parentId, $studentId, $title, $message)) {
            $success = 'Your feedback has been sent to the school.';
        } else {
            $error = 'Failed to send feedback. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Send Feedback - School Portal</title>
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
                    <h1 class="page-title">Send Feedback</h1>
                    <p class="page-subtitle">Share your feedback directly with the school administration.</p>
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
                    <h3 class="card-title">Feedback Form</h3>
                </div>
                <div class="card-body">
                    <form method="POST" action="">
                        <div class="form-group mb-3">
                            <label class="form-label" for="student_id">Related Student (optional)</label>
                            <select name="student_id" id="student_id" class="form-select">
                                <option value="">General Feedback</option>
                                <?php foreach ($students as $student): ?>
                                    <option value="<?php echo $student['id']; ?>"><?php echo htmlspecialchars($student['full_name']); ?> (<?php echo htmlspecialchars($student['class']); ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group mb-3">
                            <label class="form-label" for="title">Title *</label>
                            <input type="text" name="title" id="title" class="form-input" placeholder="Feedback title" required>
                        </div>

                        <div class="form-group mb-3">
                            <label class="form-label" for="message">Message *</label>
                            <textarea name="message" id="message" class="form-textarea" placeholder="Write your feedback here..." style="min-height: 180px;" required></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary">Send Feedback</button>
                    </form>
                </div>
            </div>
        </main>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
