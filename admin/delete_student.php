<?php
require_once __DIR__ . '/../includes/auth.php';
require_admin();
require_once __DIR__ . '/../config/db.php';

if (isset($_GET['id'])) {
    $student_id = $_GET['id'];
    
    // Lấy user_id của sinh viên này để xóa
    $stmt = $pdo->prepare("SELECT user_id FROM students WHERE id = ?");
    $stmt->execute([$student_id]);
    $student = $stmt->fetch();
    
    if ($student) {
        // Xóa tài khoản trong bảng users (sẽ tự động xóa student nhờ Cascade)
        $stmtDel = $pdo->prepare("DELETE FROM users WHERE id = ?");
        $stmtDel->execute([$student['user_id']]);
        $_SESSION['msg'] = "<div class='alert alert-success border-0' style='background: rgba(52, 211, 153, 0.2); color: #34d399;'>Đã xóa sinh viên thành công!</div>";
    }
}
header('Location: students.php');
exit;
?>