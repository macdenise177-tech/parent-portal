<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

requireParent();

$parentId = getCurrentUserId();
$students = getStudentsByParent($parentId);

$selectedStudentId = $_GET['student'] ?? ($students[0]['id'] ?? null);
$selectedStudent = null;
$caResults = [];

foreach ($students as $student) {
    if ($student['id'] == $selectedStudentId) {
        $selectedStudent = $student;
        break;
    }
}

if ($selectedStudent) {
    $caResults = getCAResults($selectedStudent['id']);
}

// Group results by subject
$groupedResults = [];
foreach ($caResults as $result) {
    $key = $result['academic_year'] . '_' . $result['term'] . '_' . $result['subject'];
    if (!isset($groupedResults[$key])) {
        $groupedResults[$key] = [
            'subject' => $result['subject'],
            'term' => $result['term'],
            'academic_year' => $result['academic_year'],
            'ca1' => null,
            'ca2' => null,
            'total' => null,
            'max_score' => $result['max_score']
        ];
    }
    $caType = strtolower($result['ca_type']);
    if ($caType === 'ca1' || $caType === 'ca2') {
        $groupedResults[$key][$caType] = $result['score'];
    } elseif ($caType === 'total' || $caType === 'ca total' || $caType === 'total ca') {
        $groupedResults[$key]['total'] = $result['score'];
        $groupedResults[$key]['max_score'] = $result['max_score'];
    } else {
        $groupedResults[$key]['total'] = $result['score'];
        $groupedResults[$key]['max_score'] = $result['max_score'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CA Results - School Portal</title>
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
                    <h1 class="page-title">Continuous Assessment Results</h1>
                    <p class="page-subtitle">View your child's CA scores</p>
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
                    <h3 class="card-title">CA Results</h3>
                </div>
                <div class="table-container">
                    <?php if (empty($groupedResults)): ?>
                        <div class="empty-state">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                            </svg>
                            <h3>No CA Results</h3>
                            <p>No continuous assessment results have been recorded yet</p>
                        </div>
                    <?php else: ?>
                        <table>
                            <thead>
                                <tr>
                                    <th>Academic Year</th>
                                    <th>Term</th>
                                    <th>Subject</th>
                                    <th>CA1</th>
                                    <th>CA2</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $summaryTotal = 0;
                                $summaryCount = 0;
                                ?>
                                <?php foreach ($groupedResults as $result): ?>
                                    <?php 
                                    $total = $result['total'] !== null
                                        ? $result['total']
                                        : (($result['ca1'] ?? 0) + ($result['ca2'] ?? 0));
                                    $maxTotal = $result['total'] !== null
                                        ? $result['max_score']
                                        : $result['max_score'] * 2;
                                    $percentage = $maxTotal > 0 ? ($total / $maxTotal) * 100 : 0;
                                    $summaryTotal += $total;
                                    $summaryCount++;
                                    ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($result['academic_year']); ?></td>
                                        <td><?php echo htmlspecialchars($result['term']); ?></td>
                                        <td><?php echo htmlspecialchars($result['subject']); ?></td>
                                        <td>
                                            <?php if ($result['ca1'] !== null): ?>
                                                <?php echo $result['ca1']; ?>/<?php echo $result['max_score']; ?>
                                            <?php else: ?>
                                                <span style="color: var(--muted);">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($result['ca2'] !== null): ?>
                                                <?php echo $result['ca2']; ?>/<?php echo $result['max_score']; ?>
                                            <?php else: ?>
                                                <span style="color: var(--muted);">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <span class="badge <?php echo $percentage >= 70 ? 'badge-success' : ($percentage >= 50 ? 'badge-warning' : 'badge-danger'); ?>">
                                                <?php echo $total; ?>/<?php echo $maxTotal; ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="5" style="text-align: right; font-weight: 700;">Average Score</td>
                                    <td>
                                        <span class="badge badge-info">
                                            <?php echo $summaryCount > 0 ? round($summaryTotal / $summaryCount, 1) : '0'; ?>
                                        </span>
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
