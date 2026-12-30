<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

requireParent();

$parentId = getCurrentUserId();
$students = getStudentsByParent($parentId);

$selectedStudentId = $_GET['student'] ?? ($students[0]['id'] ?? null);
$selectedStudent = null;
$conductRecords = [];

foreach ($students as $student) {
    if ($student['id'] == $selectedStudentId) {
        $selectedStudent = $student;
        break;
    }
}

if ($selectedStudent) {
    $conductRecords = getConduct($selectedStudent['id'], 50);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conduct - School Portal</title>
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
                    <h1 class="page-title">Conduct Records</h1>
                    <p class="page-subtitle">View your child's behavior in class</p>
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
            
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Conduct History</h3>
                </div>
                <div class="table-container">
                    <?php if (empty($conductRecords)): ?>
                        <div class="empty-state">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                            <h3>No Conduct Records</h3>
                            <p>No conduct records have been recorded yet</p>
                        </div>
                    <?php else: ?>
                        <table>
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Conduct</th>
                                    <th>Description</th>
                                    <th>Recorded By</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($conductRecords as $conduct): ?>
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
                                        <td><?php echo htmlspecialchars($conduct['description'] ?? '-'); ?></td>
                                        <td><?php echo htmlspecialchars($conduct['recorded_by_name']); ?></td>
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
