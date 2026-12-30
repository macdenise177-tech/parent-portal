<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

requireAdmin();

$students = getAllStudents();
$parents = getAllParents();
$success = '';
$error = '';

// Handle adding new student
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_student') {
    $studentId = $_POST['student_code'] ?? '';
    $fullName = $_POST['full_name'] ?? '';
    $class = $_POST['class'] ?? '';
    $parentId = $_POST['parent_id'] ?? '';
    $dateOfBirth = $_POST['date_of_birth'] ?? null;
    $gender = $_POST['gender'] ?? '';
    
    if (empty($studentId) || empty($fullName) || empty($class) || empty($parentId) || empty($gender)) {
        $error = 'Please fill in all required fields';
    } else {
        $conn = getConnection();
        $stmt = $conn->prepare("INSERT INTO students (student_id, full_name, class, parent_id, date_of_birth, gender, admission_date) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $admissionDate = date('Y-m-d');
        $stmt->bind_param("sssisss", $studentId, $fullName, $class, $parentId, $dateOfBirth, $gender, $admissionDate);
        
        if ($stmt->execute()) {
            $success = 'Student added successfully';
            $students = getAllStudents(); // Refresh list
        } else {
            $error = 'Failed to add student. Student ID might already exist.';
        }
        $stmt->close();
        $conn->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Students - School Portal</title>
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
                    <h1 class="page-title">Students</h1>
                    <p class="page-subtitle">Manage all registered students</p>
                </div>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addStudentModal">
                    <i class="bi bi-plus-circle me-2"></i>Add Student
                </button>
            </div>
            
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">All Students (<?php echo count($students); ?>)</h3>
                </div>
                <div class="table-container">
                    <?php if (empty($students)): ?>
                        <div class="empty-state">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                            <h3>No Students</h3>
                            <p>No students have been registered yet</p>
                        </div>
                    <?php else: ?>
                        <table>
                            <thead>
                                <tr>
                                    <th>Student ID</th>
                                    <th>Name</th>
                                    <th>Class</th>
                                    <th>Gender</th>
                                    <th>Parent</th>
                                    <th>Contact</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($students as $student): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($student['student_id']); ?></td>
                                        <td><?php echo htmlspecialchars($student['full_name']); ?></td>
                                        <td><?php echo htmlspecialchars($student['class']); ?></td>
                                        <td>
                                            <span class="badge <?php echo $student['gender'] === 'male' ? 'badge-info' : 'badge-muted'; ?>">
                                                <?php echo ucfirst($student['gender']); ?>
                                            </span>
                                        </td>
                                        <td><?php echo htmlspecialchars($student['parent_name']); ?></td>
                                        <td><?php echo htmlspecialchars($student['parent_email']); ?></td>
                                        <td>
                                            <a href="../admin/student-view.php?id=<?php echo $student['id']; ?>" class="btn btn-sm btn-secondary">
                                                View
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>
    
    <!-- Add Student Modal - Bootstrap Modal -->
    <div class="modal fade" id="addStudentModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-light border-bottom">
                    <div>
                        <h5 class="modal-title fw-bold">
                            <i class="bi bi-person-plus-fill text-primary me-2"></i>Add New Student
                        </h5>
                        <p class="text-muted small mb-0">Fill in the student details below</p>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="">
                    <input type="hidden" name="action" value="add_student">
                    <div class="modal-body p-4">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold" for="student_code">
                                    <i class="bi bi-hash me-1"></i>Student ID <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="student_code" id="student_code" class="form-control form-control-lg" 
                                       placeholder="e.g., STU001" required>
                                <small class="text-muted">Unique student identifier</small>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold" for="gender">
                                    <i class="bi bi-person me-1"></i>Gender <span class="text-danger">*</span>
                                </label>
                                <select name="gender" id="gender" class="form-select form-select-lg" required>
                                    <option value="">-- Select Gender --</option>
                                    <option value="male">Male</option>
                                    <option value="female">Female</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold" for="full_name">
                                <i class="bi bi-person-lines-fill me-1"></i>Full Name <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="full_name" id="full_name" class="form-control form-control-lg" 
                                   placeholder="Enter student's full name" required>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold" for="class">
                                    <i class="bi bi-book-fill me-1"></i>Class <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="class" id="class" class="form-control form-control-lg" 
                                       placeholder="e.g., Grade 10A" required>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold" for="date_of_birth">
                                    <i class="bi bi-calendar-event me-1"></i>Date of Birth
                                </label>
                                <input type="date" name="date_of_birth" id="date_of_birth" class="form-control form-control-lg">
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-semibold" for="parent_id">
                                <i class="bi bi-people-fill me-1"></i>Assign Parent <span class="text-danger">*</span>
                            </label>
                            <select name="parent_id" id="parent_id" class="form-select form-select-lg" required>
                                <option value="">-- Select a Parent --</option>
                                <?php foreach ($parents as $parent): ?>
                                    <option value="<?php echo $parent['id']; ?>">
                                        <?php echo htmlspecialchars($parent['full_name']); ?> 
                                        <span class="text-muted">(<?php echo htmlspecialchars($parent['email']); ?>)</span>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <?php if (empty($parents)): ?>
                                <small class="text-warning d-block mt-2">
                                    <i class="bi bi-exclamation-triangle me-1"></i>No parents available. Please add parents first.
                                </small>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="modal-footer bg-light border-top">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="bi bi-x-circle me-2"></i>Cancel
                        </button>
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="bi bi-check-circle me-2"></i>Add Student
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
