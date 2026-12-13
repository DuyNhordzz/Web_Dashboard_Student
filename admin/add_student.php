<?php
require_once __DIR__ . '/../includes/auth.php';
require_admin();
require_once __DIR__ . '/../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_code = trim($_POST['student_code']);
    $full_name = trim($_POST['full_name']);
    $class = trim($_POST['class']);
    $email = trim($_POST['email']);
    
    // Mật khẩu mặc định cho sinh viên mới là 123456
    $default_password = password_hash('123456', PASSWORD_DEFAULT);

    try {
        $pdo->beginTransaction();

        // 1. Tạo tài khoản đăng nhập (Dùng mã SV làm username)
        $stmtUser = $pdo->prepare("INSERT INTO users (username, password_hash, role, status) VALUES (?, ?, 'student', 1)");
        $stmtUser->execute([$student_code, $default_password]);
        $user_id = $pdo->lastInsertId();

        // 2. Tạo hồ sơ sinh viên
        $stmtStudent = $pdo->prepare("INSERT INTO students (user_id, student_code, full_name, class, email) VALUES (?, ?, ?, ?, ?)");
        $stmtStudent->execute([$user_id, $student_code, $full_name, $class, $email]);

        $pdo->commit();
        $_SESSION['msg'] = "<div class='alert alert-success border-0' style='background: rgba(52, 211, 153, 0.2); color: #34d399;'>Thêm sinh viên thành công! Mật khẩu mặc định là 123456</div>";
    } catch (Exception $e) {
        $pdo->rollBack();
        $_SESSION['msg'] = "<div class='alert alert-danger border-0' style='background: rgba(248, 113, 113, 0.2); color: #f87171;'>Lỗi: Mã sinh viên hoặc tài khoản đã tồn tại!</div>";
    }
}
header('Location: students.php');
exit;
?>
