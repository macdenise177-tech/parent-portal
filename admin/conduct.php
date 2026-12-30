<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

requireAdmin();

$students = getAllStudents();
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $studentId = $_POST['student_id'] ?? '';
    $date = $_POST['date'] ?? '';
    $conductType = $_POST['conduct_type'] ?? '';
    $description = $_POST['description'] ?? '';
    $notifyParent = isset($_POST['notify_parent']);
    
    if (empty($studentId) || empty($date) || empty($conductType)) {
        $error = 'Please fill in all required fields';
    } else {
        if (addConduct($studentId, $date, $conductType, $description, getCurrentUserId())) {
            $success = 'Conduct record added successfully';
            
            // Send notification to parent if requested
            if ($notifyParent) {
                $student = getStudentById($studentId);
                $conductText = ucfirst(str_replace('_', ' ', $conductType));
                sendNotification(
                    $student['parent_id'],
                    $studentId,
                    "Conduct Report: $conductText",
                    "A conduct record has been added for {$student['full_name']}. Conduct: $conductText. " . ($description ? "Details: $description" : ''),
                    'conduct',
                    getCurrentUserId()
                );
            }
        } else {
            $error = 'Failed to add conduct record';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Record Conduct - School Portal</title>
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
                    <h1 class="page-title">Record Conduct</h1>
                    <p class="page-subtitle">Record student behavior and conduct in class</p>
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
                    <h3 class="card-title">Conduct Form</h3>
                </div>
                <div class="card-body">
                    <form method="POST" action="">
                        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1rem;">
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
                                <label class="form-label" for="date">Date *</label>
                                <input type="date" name="date" id="date" class="form-input" value="<?php echo date('Y-m-d'); ?>" required>
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label" for="conduct_type">Conduct Type *</label>
                                <select name="conduct_type" id="conduct_type" class="form-select" required>
                                    <option value="">Select Conduct</option>
                                    <option value="excellent">Excellent</option>
                                    <option value="good">Good</option>
                                    <option value="satisfactory">Satisfactory</option>
                                    <option value="needs_improvement">Needs Improvement</option>
                                    <option value="poor">Poor</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label" for="description">Description</label>
                            <textarea name="description" id="description" class="form-textarea" placeholder="Describe the behavior or incident..."></textarea>
                        </div>
                        
                        <div class="form-group">
                            <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                                <input type="checkbox" name="notify_parent" value="1">
                                <span>Notify parent about this conduct record</span>
                            </label>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">Record Conduct</button>
                    </form>
                </div>
            </div>
        </main>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
