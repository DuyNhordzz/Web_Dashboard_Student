<?php
// Đường dẫn lùi 1 cấp để gọi file
require_once __DIR__ . '/../includes/auth.php';
require_admin(); // Bắt buộc phải là admin
require_once __DIR__ . '/../config/db.php';

// Lấy số liệu thống kê tổng quan
$totalStudents = $pdo->query("SELECT COUNT(*) FROM students")->fetchColumn();
$totalSubjects = $pdo->query("SELECT COUNT(*) FROM subjects")->fetchColumn();
$totalNotis = $pdo->query("SELECT COUNT(*) FROM notifications")->fetchColumn();

include __DIR__ . '/../includes/header.php'; 
?>
<div class="d-flex">
    <?php include __DIR__ . '/../includes/sidebar.php'; ?>
    
    <main class="flex-grow-1 p-5">
        <h2 class="fw-bold mb-4 text-main">Tổng Quan Hệ Thống</h2>
        <p class="text-muted">Chào mừng Quản trị viên <b><?= htmlspecialchars($_SESSION['username']) ?></b> quay trở lại.</p>

        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <div class="glass-card p-4 text-center">
                    <i class="bi bi-people-fill fs-1 text-glow-purple mb-3 d-block"></i>
                    <h3 class="fw-bold text-main"><?= $totalStudents ?></h3>
                    <p class="text-muted mb-0">Tổng Sinh Viên</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="glass-card p-4 text-center">
                    <i class="bi bi-book-fill fs-1 text-glow-green mb-3 d-block"></i>
                    <h3 class="fw-bold text-main"><?= $totalSubjects ?></h3>
                    <p class="text-muted mb-0">Môn Học</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="glass-card p-4 text-center">
                    <i class="bi bi-bell-fill fs-1 text-glow-yellow mb-3 d-block"></i>
                    <h3 class="fw-bold text-main"><?= $totalNotis ?></h3>
                    <p class="text-muted mb-0">Thông Báo Đã Đăng</p>
                </div>
            </div>
        </div>

        <div class="glass-card p-4">
            <h5 class="fw-bold text-main mb-3">Lối tắt quản lý</h5>
            <div class="d-flex gap-3">
                <a href="students.php" class="btn btn-primary px-4 py-2" style="background: #7c3aed; border: none;"><i class="bi bi-person-lines-fill me-2"></i>Quản lý Sinh Viên</a>
                <button class="btn btn-outline-secondary border-0" style="background: var(--glass-bg); color: var(--text-main);"><i class="bi bi-journal-plus me-2"></i>Quản lý Môn Học</button>
            </div>
        </div>
    </main>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>