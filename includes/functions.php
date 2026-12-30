<?php
require_once __DIR__ . '/../config/database.php';

/**
 * Get students for a parent
 */
function getStudentsByParent($parentId) {
    $conn = getConnection();
    $stmt = $conn->prepare("SELECT * FROM students WHERE parent_id = ?");
    $stmt->bind_param("i", $parentId);
    $stmt->execute();
    $result = $stmt->get_result();
    $students = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    $conn->close();
    return $students;
}

/**
 * Get all students (for admin)
 */
function getAllStudents() {
    $conn = getConnection();
    $result = $conn->query("SELECT s.*, u.full_name as parent_name, u.email as parent_email 
                           FROM students s 
                           JOIN users u ON s.parent_id = u.id 
                           ORDER BY s.full_name");
    $students = $result->fetch_all(MYSQLI_ASSOC);
    $conn->close();
    return $students;
}

/**
 * Get student by ID
 */
function getStudentById($studentId) {
    $conn = getConnection();
    $stmt = $conn->prepare("SELECT s.*, u.full_name as parent_name, u.email as parent_email, u.phone as parent_phone
                           FROM students s 
                           JOIN users u ON s.parent_id = u.id 
                           WHERE s.id = ?");
    $stmt->bind_param("i", $studentId);
    $stmt->execute();
    $result = $stmt->get_result();
    $student = $result->fetch_assoc();
    $stmt->close();
    $conn->close();
    return $student;
}

/**
 * Get attendance records for a student
 */
function getAttendance($studentId, $limit = 30) {
    $conn = getConnection();
    $stmt = $conn->prepare("SELECT a.*, u.full_name as recorded_by_name 
                           FROM attendance a 
                           JOIN users u ON a.recorded_by = u.id 
                           WHERE a.student_id = ? 
                           ORDER BY a.date DESC 
                           LIMIT ?");
    $stmt->bind_param("ii", $studentId, $limit);
    $stmt->execute();
    $result = $stmt->get_result();
    $attendance = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    $conn->close();
    return $attendance;
}

/**
 * Get attendance statistics for a student
 */
function getAttendanceStats($studentId) {
    $conn = getConnection();
    $stmt = $conn->prepare("SELECT 
                            COUNT(*) as total,
                            SUM(CASE WHEN status = 'present' THEN 1 ELSE 0 END) as present,
                            SUM(CASE WHEN status = 'absent' THEN 1 ELSE 0 END) as absent,
                            SUM(CASE WHEN status = 'late' THEN 1 ELSE 0 END) as late,
                            SUM(CASE WHEN status = 'excused' THEN 1 ELSE 0 END) as excused
                           FROM attendance WHERE student_id = ?");
    $stmt->bind_param("i", $studentId);
    $stmt->execute();
    $result = $stmt->get_result();
    $stats = $result->fetch_assoc();
    $stmt->close();
    $conn->close();
    return $stats;
}

/**
 * Get conduct records for a student
 */
function getConduct($studentId, $limit = 20) {
    $conn = getConnection();
    $stmt = $conn->prepare("SELECT c.*, u.full_name as recorded_by_name 
                           FROM conduct c 
                           JOIN users u ON c.recorded_by = u.id 
                           WHERE c.student_id = ? 
                           ORDER BY c.date DESC 
                           LIMIT ?");
    $stmt->bind_param("ii", $studentId, $limit);
    $stmt->execute();
    $result = $stmt->get_result();
    $conduct = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    $conn->close();
    return $conduct;
}

/**
 * Get CA results for a student
 */
function getCAResults($studentId, $academicYear = null) {
    $conn = getConnection();
    $sql = "SELECT ca.*, u.full_name as recorded_by_name 
            FROM ca_results ca 
            JOIN users u ON ca.recorded_by = u.id 
            WHERE ca.student_id = ?";
    
    if ($academicYear) {
        $sql .= " AND ca.academic_year = ?";
    }
    
    $sql .= " ORDER BY ca.academic_year DESC, ca.term, ca.subject, ca.ca_type";
    
    $stmt = $conn->prepare($sql);
    
    if ($academicYear) {
        $stmt->bind_param("is", $studentId, $academicYear);
    } else {
        $stmt->bind_param("i", $studentId);
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    $caResults = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    $conn->close();
    return $caResults;
}

/**
 * Get semester results for a student
 */
function getSemesterResults($studentId, $semester = null, $academicYear = null) {
    $conn = getConnection();
    $sql = "SELECT sr.*, u.full_name as recorded_by_name 
            FROM semester_results sr 
            JOIN users u ON sr.recorded_by = u.id 
            WHERE sr.student_id = ?";
    
    if ($semester) {
        $sql .= " AND sr.semester = ?";
    }
    if ($academicYear) {
        $sql .= " AND sr.academic_year = ?";
    }
    
    $sql .= " ORDER BY sr.academic_year DESC, sr.semester, sr.subject";
    
    $stmt = $conn->prepare($sql);
    
    if ($semester && $academicYear) {
        $stmt->bind_param("iss", $studentId, $semester, $academicYear);
    } elseif ($semester) {
        $stmt->bind_param("is", $studentId, $semester);
    } elseif ($academicYear) {
        $stmt->bind_param("is", $studentId, $academicYear);
    } else {
        $stmt->bind_param("i", $studentId);
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    $semesterResults = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    $conn->close();
    return $semesterResults;
}

/**
 * Get disciplinary summons for a student
 */
function getDisciplinarySummons($studentId) {
    $conn = getConnection();
    $stmt = $conn->prepare("SELECT ds.*, u.full_name as issued_by_name 
                           FROM disciplinary_summons ds 
                           JOIN users u ON ds.issued_by = u.id 
                           WHERE ds.student_id = ? 
                           ORDER BY ds.summon_date DESC");
    $stmt->bind_param("i", $studentId);
    $stmt->execute();
    $result = $stmt->get_result();
    $summons = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    $conn->close();
    return $summons;
}

/**
 * Get notifications for a parent
 */
function getNotifications($parentId, $unreadOnly = false) {
    $conn = getConnection();
    $sql = "SELECT n.*, u.full_name as sent_by_name, s.full_name as student_name 
            FROM notifications n 
            JOIN users u ON n.sent_by = u.id 
            LEFT JOIN students s ON n.student_id = s.id 
            WHERE n.parent_id = ?";
    
    if ($unreadOnly) {
        $sql .= " AND n.is_read = 0";
    }
    
    $sql .= " ORDER BY n.created_at DESC";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $parentId);
    $stmt->execute();
    $result = $stmt->get_result();
    $notifications = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    $conn->close();
    return $notifications;
}

/**
 * Get unread notification count
 */
function getUnreadNotificationCount($parentId) {
    $conn = getConnection();
    $stmt = $conn->prepare("SELECT COUNT(*) as count FROM notifications WHERE parent_id = ? AND is_read = 0");
    $stmt->bind_param("i", $parentId);
    $stmt->execute();
    $result = $stmt->get_result();
    $count = $result->fetch_assoc()['count'];
    $stmt->close();
    $conn->close();
    return $count;
}

/**
 * Mark notification as read
 */
function markNotificationAsRead($notificationId, $parentId) {
    $conn = getConnection();
    $stmt = $conn->prepare("UPDATE notifications SET is_read = 1 WHERE id = ? AND parent_id = ?");
    $stmt->bind_param("ii", $notificationId, $parentId);
    $result = $stmt->execute();
    $stmt->close();
    $conn->close();
    return $result;
}

/**
 * Add attendance record (admin function)
 */
function addAttendance($studentId, $date, $status, $remarks, $recordedBy) {
    $conn = getConnection();
    $stmt = $conn->prepare("INSERT INTO attendance (student_id, date, status, remarks, recorded_by) 
                           VALUES (?, ?, ?, ?, ?) 
                           ON DUPLICATE KEY UPDATE status = VALUES(status), remarks = VALUES(remarks), recorded_by = VALUES(recorded_by)");
    $stmt->bind_param("isssi", $studentId, $date, $status, $remarks, $recordedBy);
    $result = $stmt->execute();
    $stmt->close();
    $conn->close();
    return $result;
}

/**
 * Add conduct record (admin function)
 */
function addConduct($studentId, $date, $conductType, $description, $recordedBy) {
    $conn = getConnection();
    $stmt = $conn->prepare("INSERT INTO conduct (student_id, date, conduct_type, description, recorded_by) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("isssi", $studentId, $date, $conductType, $description, $recordedBy);
    $result = $stmt->execute();
    $stmt->close();
    $conn->close();
    return $result;
}

/**
 * Add CA result (admin function)
 */
function addCAResult($studentId, $subject, $caType, $score, $maxScore, $term, $academicYear, $recordedBy) {
    $conn = getConnection();
    $stmt = $conn->prepare("INSERT INTO ca_results (student_id, subject, ca_type, score, max_score, term, academic_year, recorded_by) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("issddssi", $studentId, $subject, $caType, $score, $maxScore, $term, $academicYear, $recordedBy);
    $result = $stmt->execute();
    $stmt->close();
    $conn->close();
    return $result;
}

/**
 * Add semester result (admin function)
 */
function addSemesterResult($studentId, $subject, $examScore, $maxScore, $totalCA, $totalScore, $grade, $semester, $academicYear, $recordedBy) {
    $conn = getConnection();
    $stmt = $conn->prepare("INSERT INTO semester_results (student_id, subject, exam_score, max_score, total_ca, total_score, grade, semester, academic_year, recorded_by) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("isddddsssi", $studentId, $subject, $examScore, $maxScore, $totalCA, $totalScore, $grade, $semester, $academicYear, $recordedBy);
    $result = $stmt->execute();
    $stmt->close();
    $conn->close();
    return $result;
}

function createParentFeedbackTable() {
    $conn = getConnection();
    $sql = "CREATE TABLE IF NOT EXISTS parent_feedback (
        id INT AUTO_INCREMENT PRIMARY KEY,
        parent_id INT NOT NULL,
        student_id INT DEFAULT NULL,
        title VARCHAR(255) NOT NULL,
        message TEXT NOT NULL,
        status ENUM('new','reviewed') NOT NULL DEFAULT 'new',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (parent_id) REFERENCES users(id),
        FOREIGN KEY (student_id) REFERENCES students(id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    $result = $conn->query($sql);
    $conn->close();
    return $result;
}

function addParentFeedback($parentId, $studentId, $title, $message) {
    createParentFeedbackTable();
    $conn = getConnection();
    $stmt = $conn->prepare("INSERT INTO parent_feedback (parent_id, student_id, title, message) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("iiss", $parentId, $studentId, $title, $message);
    $result = $stmt->execute();
    $stmt->close();
    $conn->close();
    return $result;
}

function getAllParentFeedback() {
    createParentFeedbackTable();
    $conn = getConnection();
    $result = $conn->query("SELECT pf.*, u.full_name as parent_name, s.full_name as student_name
                           FROM parent_feedback pf
                           JOIN users u ON pf.parent_id = u.id
                           LEFT JOIN students s ON pf.student_id = s.id
                           ORDER BY pf.created_at DESC");
    $feedback = $result->fetch_all(MYSQLI_ASSOC);
    $conn->close();
    return $feedback;
}

/**
 * Add disciplinary summon (admin function)
 */
function addDisciplinarySummon($studentId, $summonDate, $reason, $description, $issuedBy) {
    $conn = getConnection();
    $stmt = $conn->prepare("INSERT INTO disciplinary_summons (student_id, summon_date, reason, description, issued_by) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("isssi", $studentId, $summonDate, $reason, $description, $issuedBy);
    $result = $stmt->execute();
    $stmt->close();
    $conn->close();
    return $result;
}

/**
 * Send notification to parent (admin function)
 */
function sendNotification($parentId, $studentId, $title, $message, $type, $sentBy) {
    $conn = getConnection();
    $stmt = $conn->prepare("INSERT INTO notifications (parent_id, student_id, title, message, type, sent_by) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("iisssi", $parentId, $studentId, $title, $message, $type, $sentBy);
    $result = $stmt->execute();
    $stmt->close();
    $conn->close();
    return $result;
}

/**
 * Get all parents (for admin)
 */
function getAllParents() {
    $conn = getConnection();
    $result = $conn->query("SELECT * FROM users WHERE role = 'parent' ORDER BY full_name");
    $parents = $result->fetch_all(MYSQLI_ASSOC);
    $conn->close();
    return $parents;
}

/**
 * Calculate grade from score
 */
function calculateGrade($score, $maxScore = 100) {
    $percentage = ($score / $maxScore) * 100;
    
    if ($percentage >= 90) return 'A+';
    if ($percentage >= 80) return 'A';
    if ($percentage >= 70) return 'B+';
    if ($percentage >= 60) return 'B';
    if ($percentage >= 50) return 'C';
    if ($percentage >= 40) return 'D';
    return 'F';
}

/**
 * Format date for display
 */
function formatDate($date) {
    return date('M d, Y', strtotime($date));
}

/**
 * Format datetime for display
 */
function formatDateTime($datetime) {
    return date('M d, Y h:i A', strtotime($datetime));
}

/**
 * Time ago format
 */
function timeAgo($datetime) {
    $time = strtotime($datetime);
    $diff = time() - $time;
    
    if ($diff < 60) return 'Just now';
    if ($diff < 3600) return floor($diff / 60) . ' minutes ago';
    if ($diff < 86400) return floor($diff / 3600) . ' hours ago';
    if ($diff < 604800) return floor($diff / 86400) . ' days ago';
    
    return formatDate($datetime);
}
?>
