<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

requireAdmin();

$students = getAllStudents();
$success = '';
$error = '';

$resultType = $_GET['type'] ?? 'ca';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $studentId = $_POST['student_id'] ?? '';
    $subject = $_POST['subject'] ?? '';
    $academicYear = $_POST['academic_year'] ?? '';
    $notifyParent = isset($_POST['notify_parent']);
    
    if ($resultType === 'ca') {
        $term = $_POST['term'] ?? '';
        $caType = $_POST['ca_type'] ?? '';

        if (isset($_POST['batch_ca_submit'])) {
            $subjects = $_POST['subjects'] ?? [];
            $scores = $_POST['scores'] ?? [];
            $maxScores = $_POST['max_scores'] ?? [];

            if (empty($studentId) || empty($term) || empty($academicYear)) {
                $error = 'Please select student, term, and academic year for batch CA entry';
            } else {
                $student = getStudentById($studentId);
                $savedCount = 0;
                $totalSum = 0;
                $batchFailed = false;

                foreach ($subjects as $index => $subjectName) {
                    $subjectName = trim($subjectName);
                    if ($subjectName === '') {
                        continue;
                    }

                    $score = $scores[$index] ?? '';
                    $maxScore = $maxScores[$index] ?? 20;

                    if ($score === '' || !is_numeric($score)) {
                        $error = 'Please enter a valid score for every filled subject';
                        $batchFailed = true;
                        break;
                    }

                    $score = floatval($score);
                    $maxScore = floatval($maxScore);
                    $totalSum += $score;

                    if (!addCAResult($studentId, $subjectName, 'Total', $score, $maxScore, $term, $academicYear, getCurrentUserId())) {
                        $error = 'Failed to save batch CA results. Please try again.';
                        $batchFailed = true;
                        break;
                    }

                    $savedCount++;
                }

                if (!$batchFailed) {
                    if ($savedCount > 0) {
                        $average = round($totalSum / $savedCount, 1);
                        $success = "Batch CA results saved for $savedCount subjects. Average: $average";

                        if ($notifyParent && $student) {
                            sendNotification(
                                $student['parent_id'],
                                $studentId,
                                'Batch CA Results Recorded',
                                "Batch CA results have been recorded for {$student['full_name']}. Average score: $average.",
                                'ca_result',
                                getCurrentUserId()
                            );
                        }
                    } else {
                        $error = 'Please enter at least one subject to save.';
                    }
                }
            }
        } else {
            $score = $_POST['score'] ?? '';
            $maxScore = $_POST['max_score'] ?? 20;
            
            if (empty($studentId) || empty($subject) || empty($caType) || empty($term) || $score === '') {
                $error = 'Please fill in all required fields';
            } else {
                if (addCAResult($studentId, $subject, $caType, $score, $maxScore, $term, $academicYear, getCurrentUserId())) {
                    $success = 'CA result added successfully';
                    
                    if ($notifyParent) {
                        $student = getStudentById($studentId);
                        sendNotification(
                            $student['parent_id'],
                            $studentId,
                            "CA Result: $subject - $caType",
                            "CA result has been recorded for {$student['full_name']}. Subject: $subject, $caType Score: $score/$maxScore",
                            'ca_result',
                            getCurrentUserId()
                        );
                    }
                } else {
                    $error = 'Failed to add CA result';
                }
            }
        }
    } else {
        $semester = $_POST['semester'] ?? '';
        $examScore = $_POST['exam_score'] ?? '';
        $maxScore = $_POST['max_score'] ?? 60;
        $totalCA = $_POST['total_ca'] ?? 0;
        $totalScore = floatval($examScore) + floatval($totalCA);
        $grade = calculateGrade($totalScore, 100);

        if (empty($studentId) || empty($subject) || empty($semester) || $examScore === '') {
            $error = 'Please fill in all required fields';
        } else {
            if (addSemesterResult($studentId, $subject, $examScore, $maxScore, $totalCA, $totalScore, $grade, $semester, $academicYear, getCurrentUserId())) {
                $success = 'Semester result added successfully';
                
                if ($notifyParent) {
                    $student = getStudentById($studentId);
                    sendNotification(
                        $student['parent_id'],
                        $studentId,
                        "Semester Result: $subject",
                        ucfirst($semester) . " semester result has been recorded for {$student['full_name']}. Subject: $subject, Total Score: $totalScore/100, Grade: $grade",
                        'semester_result',
                        getCurrentUserId()
                    );
                }
            } else {
                $error = 'Failed to add semester result';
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
    <title>Enter Results - School Portal</title>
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
                    <h1 class="page-title">Enter Results</h1>
                    <p class="page-subtitle">Record CA and semester examination results</p>
                </div>
            </div>
            
            <!-- Result Type Tabs -->
            <div class="card mb-4">
                <div class="card-body" style="padding: 0.5rem;">
                    <div class="flex gap-2">
                        <a href="?type=ca" class="btn <?php echo $resultType === 'ca' ? 'btn-primary' : 'btn-secondary'; ?>">
                            CA Results
                        </a>
                        <a href="?type=semester" class="btn <?php echo $resultType === 'semester' ? 'btn-primary' : 'btn-secondary'; ?>">
                            Semester Results
                        </a>
                    </div>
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
                    <h3 class="card-title"><?php echo $resultType === 'ca' ? 'CA Result Form' : 'Semester Result Form'; ?></h3>
                </div>
                <div class="card-body">
                    <form method="POST" action="?type=<?php echo $resultType; ?>">
                        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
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
                                <label class="form-label" for="subject">Subject *</label>
                                <input type="text" name="subject" id="subject" class="form-input" placeholder="e.g., Mathematics" required>
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label" for="academic_year">Academic Year *</label>
                                <input type="text" name="academic_year" id="academic_year" class="form-input" placeholder="e.g., 2025/2026" value="<?php echo date('Y') . '/' . (date('Y') + 1); ?>" required>
                            </div>
                            
                            <?php if ($resultType === 'ca'): ?>
                                <div class="form-group">
                                    <label class="form-label" for="term">Term *</label>
                                    <select name="term" id="term" class="form-select" required>
                                        <option value="">Select Term</option>
                                        <option value="First Term">First Term</option>
                                        <option value="Second Term">Second Term</option>
                                        <option value="Third Term">Third Term</option>
                                    </select>
                                </div>
                                
                                <div class="form-group">
                                    <label class="form-label" for="ca_type">CA Type *</label>
                                    <select name="ca_type" id="ca_type" class="form-select" required>
                                        <option value="">Select CA</option>
                                        <option value="CA1">CA1</option>
                                        <option value="CA2">CA2</option>
                                    </select>
                                </div>
                                
                                <div class="form-group">
                                    <label class="form-label" for="score">Score *</label>
                                    <input type="number" name="score" id="score" class="form-input" min="0" max="20" step="0.5" required>
                                </div>
                                
                                <div class="form-group">
                                    <label class="form-label" for="max_score">Max Score</label>
                                    <input type="number" name="max_score" id="max_score" class="form-input" value="20">
                                </div>
                            <?php else: ?>
                                <div class="form-group">
                                    <label class="form-label" for="semester">Semester *</label>
                                    <select name="semester" id="semester" class="form-select" required>
                                        <option value="">Select Semester</option>
                                        <option value="first">First Semester</option>
                                        <option value="second">Second Semester</option>
                                    </select>
                                </div>
                                
                                <div class="form-group">
                                    <label class="form-label" for="total_ca">Total CA (out of 40)</label>
                                    <input type="number" name="total_ca" id="total_ca" class="form-input" min="0" max="40" step="0.5" value="0">
                                </div>
                                
                                <div class="form-group">
                                    <label class="form-label" for="exam_score">Exam Score *</label>
                                    <input type="number" name="exam_score" id="exam_score" class="form-input" min="0" max="60" step="0.5" required>
                                </div>
                                
                                <div class="form-group">
                                    <label class="form-label" for="max_score">Max Exam Score</label>
                                    <input type="number" name="max_score" id="max_score" class="form-input" value="60">
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="form-group mt-3">
                            <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                                <input type="checkbox" name="notify_parent" value="1">
                                <span>Notify parent about this result</span>
                            </label>
                        </div>
                        
                        <button type="submit" name="save_result" class="btn btn-primary">Save Result</button>
                    </form>
                </div>
            </div>

            <?php if ($resultType === 'ca'): ?>
                <div class="card mt-4">
                    <div class="card-header">
                        <h3 class="card-title">Batch CA Results (10 subjects)</h3>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="?type=ca">
                            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin-bottom: 1rem;">
                                <div class="form-group">
                                    <label class="form-label" for="batch_student_id">Student *</label>
                                    <select name="student_id" id="batch_student_id" class="form-select" required>
                                        <option value="">Select Student</option>
                                        <?php foreach ($students as $student): ?>
                                            <option value="<?php echo $student['id']; ?>"><?php echo htmlspecialchars($student['full_name']); ?> (<?php echo htmlspecialchars($student['class']); ?>)</option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label class="form-label" for="batch_academic_year">Academic Year *</label>
                                    <input type="text" name="academic_year" id="batch_academic_year" class="form-input" placeholder="e.g., 2025/2026" value="<?php echo date('Y') . '/' . (date('Y') + 1); ?>" required>
                                </div>
                                <div class="form-group">
                                    <label class="form-label" for="batch_term">Term *</label>
                                    <select name="term" id="batch_term" class="form-select" required>
                                        <option value="">Select Term</option>
                                        <option value="First Term">First Term</option>
                                        <option value="Second Term">Second Term</option>
                                        <option value="Third Term">Third Term</option>
                                    </select>
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Subject</th>
                                            <th>Score</th>
                                            <th>Max Score</th>
                                            <th>Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php for ($i = 0; $i < 10; $i++): ?>
                                            <tr>
                                                <td><?php echo $i + 1; ?></td>
                                                <td><input type="text" name="subjects[]" class="form-input batch-subject" placeholder="Subject name"></td>
                                                <td><input type="number" name="scores[]" class="form-input batch-input" min="0" max="20" step="0.5" value="0"></td>
                                                <td><input type="number" name="max_scores[]" class="form-input batch-input" min="0" max="100" step="1" value="20"></td>
                                                <td><input type="text" class="form-input batch-total" readonly value="0"></td>
                                            </tr>
                                        <?php endfor; ?>
                                    </tbody>
                                </table>
                            </div>

                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <div>
                                    <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                                        <input type="checkbox" name="notify_parent" value="1">
                                        <span>Notify parent about this batch result</span>
                                    </label>
                                </div>
                                <div>
                                    <strong>Average:</strong>
                                    <span id="batch_average">0</span>
                                </div>
                            </div>

                            <button type="submit" name="batch_ca_submit" class="btn btn-primary">Save Batch CA Results</button>
                        </form>
                    </div>
                </div>
            <?php endif; ?>
        
        </main>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            function updateBatchTotals() {
                const rows = document.querySelectorAll('tbody tr');
                let totalSum = 0;
                let filledCount = 0;

                rows.forEach(row => {
                    const subject = row.querySelector('.batch-subject').value.trim();
                    const scoreInput = row.querySelector('input[name="scores[]"]');
                    const maxScoreInput = row.querySelector('input[name="max_scores[]"]');
                    const totalField = row.querySelector('.batch-total');

                    const score = parseFloat(scoreInput.value) || 0;
                    const maxScore = parseFloat(maxScoreInput.value) || 0;
                    const total = score;

                    totalField.value = total.toFixed(1);

                    if (subject !== '') {
                        totalSum += total;
                        filledCount += 1;
                    }
                });

                const averageElement = document.getElementById('batch_average');
                if (averageElement) {
                    averageElement.textContent = filledCount > 0 ? (totalSum / filledCount).toFixed(1) : '0';
                }
            }

            document.querySelectorAll('.batch-input, .batch-subject').forEach(input => {
                input.addEventListener('input', updateBatchTotals);
            });
            updateBatchTotals();
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
