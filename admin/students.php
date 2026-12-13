<?php
require_once __DIR__ . '/../includes/auth.php';
require_admin();
require_once __DIR__ . '/../config/db.php';

// Lấy thông báo (nếu có từ các trang xử lý thêm/sửa/xóa)
$msg = $_SESSION['msg'] ?? '';
unset($_SESSION['msg']);

// Lấy danh sách sinh viên
$stmt = $pdo->query("
    SELECT s.id, s.student_code, s.full_name, s.class, s.email, u.status 
    FROM students s 
    JOIN users u ON u.id = s.user_id
    ORDER BY s.id DESC
");
$students = $stmt->fetchAll();

include __DIR__ . '/../includes/header.php'; 
?>
<div class="d-flex">
    <?php include __DIR__ . '/../includes/sidebar.php'; ?>
    
    <main class="flex-grow-1 p-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold mb-0 text-main">Quản Lý Sinh Viên</h2>
            <!-- Nút bấm mở Modal Thêm Sinh Viên -->
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addStudentModal" style="background: #7c3aed; border: none;">
                <i class="bi bi-person-plus-fill me-2"></i>Thêm Sinh Viên
            </button>
        </div>

        <!-- Hiển thị thông báo (nếu có) -->
        <?= $msg ?>

        <div class="glass-card p-4">
            <div class="table-responsive">
                <table class="table table-glass align-middle">
                    <thead>
                        <tr>
                            <th>Mã SV</th>
                            <th>Họ Tên</th>
                            <th>Lớp</th>
                            <th>Email</th>
                            <th>Trạng Thái</th>
                            <th class="text-end">Hành Động</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($students as $row): ?>
                        <tr id="sv-<?= $row['id'] ?>">
                            <td class="fw-bold task-text"><?= htmlspecialchars($row['student_code']) ?></td>
                            <td class="text-main fw-bold"><?= htmlspecialchars($row['full_name']) ?></td>
                            <td class="text-main"><?= htmlspecialchars($row['class'] ?? '') ?></td>
                            <td class="text-muted"><?= htmlspecialchars($row['email'] ?? '') ?></td>
                            <td>
                                <?php if($row['status'] == 1): ?>
                                    <span class="badge bg-success bg-opacity-25 text-success border border-success">Hoạt động</span>
                                <?php else: ?>
                                    <span class="badge bg-danger bg-opacity-25 text-danger border border-danger">Đã khóa</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end">
                                <!-- Nút Sửa -->
                                <a href="edit_student.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-primary border-0" title="Sửa thông tin">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <!-- Nút Xóa -->
                                <a href="delete_student.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-danger border-0" onclick="return confirm('Bạn có chắc chắn muốn xóa sinh viên này? Thao tác này không thể hoàn tác!');" title="Xóa sinh viên">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        
                        <?php if (empty($students)): ?>
                            <tr><td colspan="6" class="text-center text-muted py-4">Chưa có sinh viên nào trong hệ thống.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>

<!-- MODAL THÊM SINH VIÊN MỚI -->
<div class="modal fade" id="addStudentModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content glass-card border-0" style="background: var(--bg-color); box-shadow: 0 10px 40px rgba(0,0,0,0.5);">
            <div class="modal-header border-bottom" style="border-color: var(--glass-border) !important;">
                <h5 class="modal-title text-main fw-bold">Thêm Sinh Viên Mới</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" style="filter: invert(1);"></button>
            </div>
            <form action="add_student.php" method="POST">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">Mã Sinh Viên (Dùng làm tài khoản đăng nhập)</label>
                        <input type="text" name="student_code" class="form-control form-control-glass" required placeholder="VD: SV002">
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">Họ và Tên</label>
                        <input type="text" name="full_name" class="form-control form-control-glass" required placeholder="VD: Nguyễn Văn A">
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">Lớp</label>
                        <input type="text" name="class" class="form-control form-control-glass" placeholder="VD: CNTT01">
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">Email</label>
                        <input type="email" name="email" class="form-control form-control-glass" placeholder="VD: email@example.com">
                    </div>
                    <div class="alert alert-info py-2 border-0" style="background: rgba(56, 189, 248, 0.1); color: #38bdf8;">
                        <i class="bi bi-info-circle me-1"></i> Mật khẩu mặc định của sinh viên mới là: <b>123456</b>
                    </div>
                </div>
                <div class="modal-footer border-top" style="border-color: var(--glass-border) !important;">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="background: var(--glass-bg); color: var(--text-main); border: 1px solid var(--glass-border);">Hủy</button>
                    <button type="submit" class="btn btn-primary" style="background: #7c3aed; border: none;">Lưu Sinh Viên</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>