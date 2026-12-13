<?php
require_once __DIR__ . '/../includes/auth.php';
require_admin();
require_once __DIR__ . '/../config/db.php';

$id = $_GET['id'] ?? 0;

// Lấy thông tin sinh viên hiện tại
$stmt = $pdo->prepare("SELECT s.*, u.status, u.id as user_id FROM students s JOIN users u ON u.id = s.user_id WHERE s.id = ?");
$stmt->execute([$id]);
$student = $stmt->fetch();

// Nếu không tìm thấy thì báo lỗi
if (!$student) {
    $_SESSION['msg'] = "<div class='alert alert-danger border-0' style='background: rgba(248, 113, 113, 0.2); color: #f87171;'>Không tìm thấy sinh viên này!</div>";
    header('Location: students.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name']);
    $class = trim($_POST['class']);
    $email = trim($_POST['email']);
    $status = (int)$_POST['status']; // 1 là hoạt động, 0 là khóa

    try {
        $pdo->beginTransaction();
        
        // 1. Cập nhật bảng students
        $stmt1 = $pdo->prepare("UPDATE students SET full_name = ?, class = ?, email = ? WHERE id = ?");
        $stmt1->execute([$full_name, $class, $email, $id]);

        // 2. Cập nhật trạng thái tài khoản trong bảng users
        $stmt2 = $pdo->prepare("UPDATE users SET status = ? WHERE id = ?");
        $stmt2->execute([$status, $student['user_id']]);

        $pdo->commit();
        $_SESSION['msg'] = "<div class='alert alert-success border-0' style='background: rgba(52, 211, 153, 0.2); color: #34d399;'>Cập nhật thông tin thành công!</div>";
        header('Location: students.php');
        exit;
    } catch (Exception $e) {
        $pdo->rollBack();
        $error = "Lỗi: " . $e->getMessage();
    }
}

include __DIR__ . '/../includes/header.php';
?>

<div class="d-flex">
    <?php include __DIR__ . '/../includes/sidebar.php'; ?>
    
    <main class="flex-grow-1 p-5">
        <h2 class="fw-bold mb-4 text-main">Sửa Thông Tin Sinh Viên</h2>
        
        <?php if (isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

        <div class="glass-card p-4" style="max-width: 600px;">
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label text-muted small fw-bold">Mã Sinh Viên (Không thể sửa)</label>
                    <input type="text" class="form-control form-control-glass" value="<?= htmlspecialchars($student['student_code']) ?>" disabled>
                </div>
                <div class="mb-3">
                    <label class="form-label text-muted small fw-bold">Họ và Tên</label>
                    <input type="text" name="full_name" class="form-control form-control-glass" value="<?= htmlspecialchars($student['full_name']) ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label text-muted small fw-bold">Lớp</label>
                    <input type="text" name="class" class="form-control form-control-glass" value="<?= htmlspecialchars($student['class'] ?? '') ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label text-muted small fw-bold">Email</label>
                    <input type="email" name="email" class="form-control form-control-glass" value="<?= htmlspecialchars($student['email'] ?? '') ?>">
                </div>
                <div class="mb-4">
                    <label class="form-label text-muted small fw-bold">Trạng Thái Tài Khoản</label>
                    <select name="status" class="form-select form-control-glass">
                        <option value="1" <?= $student['status'] == 1 ? 'selected' : '' ?>>Hoạt động (Mở khóa)</option>
                        <option value="0" <?= $student['status'] == 0 ? 'selected' : '' ?>>Đã khóa (Không thể đăng nhập)</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary px-4 py-2" style="background: #7c3aed; border: none;">Lưu Thay Đổi</button>
                <a href="students.php" class="btn btn-secondary px-4 py-2 ms-2" style="background: var(--glass-bg); color: var(--text-main); border: 1px solid var(--glass-border);">Hủy</a>
            </form>
        </div>
    </main>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>