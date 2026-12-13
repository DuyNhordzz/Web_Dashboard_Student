<?php
ini_set('display_errors', 1); error_reporting(E_ALL);
echo "<h2>Bắt đầu tạo dữ liệu mẫu...</h2>";

$host = 'localhost'; $dbname = 'student_dashboard'; $user = 'root'; $pass = '';
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
    echo "<p style='color:green;'>✔ Kết nối Database thành công!</p>";

    $pdo->exec("SET FOREIGN_KEY_CHECKS=0");
    foreach (['notification_reads','tuition','grades','schedules','class_sections','notifications','students','subjects','users'] as $t) {
        $pdo->exec("TRUNCATE TABLE $t");
    }
    $pdo->exec("SET FOREIGN_KEY_CHECKS=1");

    // Tài khoản
    $stmtUser = $pdo->prepare("INSERT INTO users (username, password_hash, role, status) VALUES (?, ?, ?, 1)");
    $stmtUser->execute(['sv001', password_hash('123456', PASSWORD_DEFAULT), 'student']);
    $stmtUser->execute(['admin', password_hash('123456', PASSWORD_DEFAULT), 'admin']);

    // Sinh viên
    $stmtSt = $pdo->prepare("INSERT INTO students (user_id, student_code, full_name, class, email) VALUES (?, ?, ?, ?, ?)");
    $stmtSt->execute([1, 'SV001', 'Lý Khánh Duy', 'CNTT01', 'duy@example.com']);

    // Môn học
    $stmtSub = $pdo->prepare("INSERT INTO subjects (subject_code, subject_name, credits) VALUES (?, ?, ?)");
    $stmtSub->execute(['WEB101', 'Lập trình Web', 3]);
    $stmtSub->execute(['DB201', 'Cơ sở dữ liệu', 3]);

    // Lịch học (Tự động lấy ngày hôm nay và ngày mai)
    $stmtCS = $pdo->prepare("INSERT INTO class_sections (subject_id, lecturer, semester, room) VALUES (?, ?, ?, ?)");
    $stmtCS->execute([1, 'ThS. Nguyễn Văn A', 'HK1_2024', 'A101']);
    $stmtCS->execute([2, 'TS. Trần Thị B', 'HK1_2024', 'B202']);
    $stmtSch = $pdo->prepare("INSERT INTO schedules (class_section_id, study_date, start_time, end_time) VALUES (?, ?, ?, ?)");
    $stmtSch->execute([1, date('Y-m-d'), '07:30', '09:30']); 
    $stmtSch->execute([2, date('Y-m-d', strtotime('+1 day')), '09:45', '11:45']);

    // ĐIỂM SỐ
    $stmtGr = $pdo->prepare("INSERT INTO grades (student_id, subject_id, semester, component_score, final_score, status) VALUES (?,?,?,?,?,?)");
    $stmtGr->execute([1, 1, 'HK1_2024', 8.5, 8.0, 'passed']);
    $stmtGr->execute([1, 2, 'HK1_2024', 7.5, 7.8, 'passed']);

    // HỌC PHÍ
    $stmtT = $pdo->prepare("INSERT INTO tuition (student_id, semester, amount, paid_amount, status) VALUES (?,?,?,?,?)");
    $stmtT->execute([1, 'HK1_2024', 12000000, 6000000, 'processing']);

    // Thông báo
    $stmtN = $pdo->prepare("INSERT INTO notifications (title, content, category) VALUES (?, ?, ?)");
    $stmtN->execute(['Lịch thi cuối kỳ', 'Sinh viên xem lịch thi tại phòng đào tạo.', 'exam']);

    echo "<h3 style='color:green;'>🎉 Tạo dữ liệu mẫu thành công!</h3>";
    echo "<a href='/Web_Dashboard_Student/login.php'>👉 Ra trang Đăng nhập</a>";
} catch (Exception $e) {
    echo "<h3 style='color:red;'>❌ Lỗi: " . $e->getMessage() . "</h3>";
}
?>