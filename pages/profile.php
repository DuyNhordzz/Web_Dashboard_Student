<?php
require_once __DIR__ . '/../includes/auth.php';
require_login();
require_once __DIR__ . '/../config/db.php';

// CHẶN ADMIN VÀO TRANG HỒ SƠ SINH VIÊN
if ($_SESSION['role'] === 'admin') {
    header('Location: ../admin/index.php');
    exit;
}

$studentId = $_SESSION['student_id'] ?? 0;
$message = '';

// Xử lý cập nhật thông tin
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    
    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $stmt = $pdo->prepare("UPDATE students SET email = ?, phone = ? WHERE id = ?");
        $stmt->execute([$email, $phone, $studentId]);
        $message = "<div class='alert alert-success border-0' style='background: rgba(52, 211, 153, 0.2); color: #34d399;'>Cập nhật thông tin thành công!</div>";
    } else {
        $message = "<div class='alert alert-danger border-0' style='background: rgba(248, 113, 113, 0.2); color: #f87171;'>Email không hợp lệ!</div>";
    }
}

// Lấy thông tin hiện tại
$stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
$stmt->execute([$studentId]);
$student = $stmt->fetch();

// Nếu không tìm thấy sinh viên (trường hợp hi hữu), báo lỗi thay vì crash
if (!$student) {
    die("<div style='color:white; padding: 50px; text-align:center;'>
            <h2>Lỗi: Không tìm thấy dữ liệu sinh viên!</h2>
            <a href='../login.php' class='btn btn-primary mt-3'>Đăng nhập lại</a>
         </div>");
}

include __DIR__ . '/../includes/header.php'; 
?>
<div class="d-flex">
    <?php include __DIR__ . '/../includes/sidebar.php'; ?>
    
    <main class="flex-grow-1 p-5">
        <h2 class="fw-bold mb-4 text-main">Hồ Sơ Cá Nhân</h2>
        <?= $message ?>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="glass-card p-4 text-center">
                    <i class="bi bi-person-circle text-primary" style="font-size: 5rem; filter: drop-shadow(0 0 15px rgba(124,58,237,0.5));"></i>
                    <h4 class="fw-bold mt-3 text-main"><?= htmlspecialchars($student['full_name']) ?></h4>
                    <p class="text-muted mb-0"><?= htmlspecialchars($student['student_code']) ?></p>
                </div>
            </div>
            
            <div class="col-md-8">
                <div class="glass-card p-4">
                    <h5 class="fw-bold text-main mb-4"><i class="bi bi-pencil-square text-primary me-2"></i>Thông Tin Cơ Bản</h5>
                    <form method="POST">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label text-muted small fw-bold">Họ và Tên</label>
                                <input type="text" class="form-control form-control-glass" value="<?= htmlspecialchars($student['full_name']) ?>" disabled>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted small fw-bold">Mã Sinh Viên</label>
                                <input type="text" class="form-control form-control-glass" value="<?= htmlspecialchars($student['student_code']) ?>" disabled>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted small fw-bold">Lớp</label>
                                <input type="text" class="form-control form-control-glass" value="<?= htmlspecialchars($student['class'] ?? 'Chưa cập nhật') ?>" disabled>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted small fw-bold">Ngành Học</label>
                                <input type="text" class="form-control form-control-glass" value="<?= htmlspecialchars($student['major'] ?? 'Chưa cập nhật') ?>" disabled>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-primary small fw-bold">Email (Có thể sửa)</label>
                                <input type="email" name="email" class="form-control form-control-glass" value="<?= htmlspecialchars($student['email'] ?? '') ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-primary small fw-bold">Số Điện Thoại (Có thể sửa)</label>
                                <input type="text" name="phone" class="form-control form-control-glass" value="<?= htmlspecialchars($student['phone'] ?? '') ?>" required>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary mt-4 px-4 py-2 fw-bold" style="background: #7c3aed; border: none;">Lưu Thay Đổi</button>
                    </form>
                </div>
            </div>
        </div>
    </main>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>