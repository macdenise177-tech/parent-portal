<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

requireParent();

$parentId = getCurrentUserId();
$students = getStudentsByParent($parentId);

$selectedStudentId = $_GET['student'] ?? ($students[0]['id'] ?? null);
$selectedStudent = null;
$semesterResults = [];

foreach ($students as $student) {
    if ($student['id'] == $selectedStudentId) {
        $selectedStudent = $student;
        break;
    }
}

if ($selectedStudent) {
    $semesterResults = getSemesterResults($selectedStudent['id']);
}

// Group by academic year and semester
$groupedBySemester = [];
foreach ($semesterResults as $result) {
    $key = $result['academic_year'] . '_' . $result['semester'];
    if (!isset($groupedBySemester[$key])) {
        $groupedBySemester[$key] = [
            'academic_year' => $result['academic_year'],
            'semester' => $result['semester'],
            'subjects' => []
        ];
    }
    $groupedBySemester[$key]['subjects'][] = $result;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Semester Results - School Portal</title>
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
                    <h1 class="page-title">Semester Results</h1>
                    <p class="page-subtitle">View your child's semester examination results</p>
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
            
            <?php if (empty($groupedBySemester)): ?>
                <div class="card">
                    <div class="empty-state">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                        <h3>No Semester Results</h3>
                        <p>No semester examination results have been recorded yet</p>
                    </div>
                </div>
            <?php else: ?>
                <?php foreach ($groupedBySemester as $semester): ?>
                    <div class="card mb-4">
                        <div class="card-header">
                            <h3 class="card-title">
                                <?php echo ucfirst($semester['semester']); ?> Semester - <?php echo htmlspecialchars($semester['academic_year']); ?>
                            </h3>
                        </div>
                        <div class="table-container">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Subject</th>
                                        <th>CA Total</th>
                                        <th>Exam Score</th>
                                        <th>Total Score</th>
                                        <th>Grade</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $grandTotal = 0;
                                    $maxGrandTotal = 0;
                                    foreach ($semester['subjects'] as $subject): 
                                        $grandTotal += $subject['total_score'];
                                        $maxGrandTotal += ($subject['max_score'] + 40); // Assuming 40 is max CA
                                    ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($subject['subject']); ?></td>
                                            <td><?php echo $subject['total_ca']; ?>/40</td>
                                            <td><?php echo $subject['exam_score']; ?>/<?php echo $subject['max_score']; ?></td>
                                            <td><strong><?php echo $subject['total_score']; ?>/100</strong></td>
                                            <td>
                                                <?php 
                                                $gradeBadge = match(true) {
                                                    $subject['total_score'] >= 80 => 'badge-success',
                                                    $subject['total_score'] >= 60 => 'badge-info',
                                                    $subject['total_score'] >= 50 => 'badge-warning',
                                                    default => 'badge-danger'
                                                };
                                                ?>
                                                <span class="badge <?php echo $gradeBadge; ?>">
                                                    <?php echo $subject['grade']; ?>
                                                </span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                                <tfoot>
                                    <tr style="background: var(--background); font-weight: 600;">
                                        <td colspan="3">Overall Average</td>
                                        <td>
                                            <?php 
                                            $average = count($semester['subjects']) > 0 
                                                ? round($grandTotal / count($semester['subjects']), 1) 
                                                : 0;
                                            echo $average; 
                                            ?>%
                                        </td>
                                        <td>
                                            <span class="badge <?php echo $average >= 80 ? 'badge-success' : ($average >= 60 ? 'badge-info' : ($average >= 50 ? 'badge-warning' : 'badge-danger')); ?>">
                                                <?php echo calculateGrade($average, 100); ?>
                                            </span>
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </main>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
