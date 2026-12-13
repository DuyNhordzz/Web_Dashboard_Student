<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';

if (is_logged_in()) {
    // Nếu đã đăng nhập, tự động chuyển hướng đúng vai trò
    if ($_SESSION['role'] === 'admin') {
        header('Location: admin/index.php');
    } else {
        header('Location: pages/dashboard.php');
    }
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Vui lòng nhập đầy đủ tài khoản và mật khẩu.';
    } else {
        $stmt = $pdo->prepare("SELECT id, username, password_hash, role, status FROM users WHERE username = ? LIMIT 1");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if (!$user) {
            $error = 'Tài khoản không tồn tại.';
        } elseif ($user['status'] != 1) {
            $error = 'Tài khoản đã bị khóa.';
        } elseif (!password_verify($password, $user['password_hash'])) {
            $error = 'Mật khẩu không đúng.';
        } else {
            $_SESSION['user_id']  = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role']     = $user['role'];

            if ($user['role'] === 'student') {
                $stmt2 = $pdo->prepare("SELECT id, student_code, full_name FROM students WHERE user_id = ?");
                $stmt2->execute([$user['id']]);
                $sv = $stmt2->fetch();
                if ($sv) {
                    $_SESSION['student_id']    = $sv['id'];
                    $_SESSION['student_code']  = $sv['student_code'];
                    $_SESSION['full_name']     = $sv['full_name'];
                }
                // Sinh viên vào Dashboard sinh viên
                header('Location: pages/dashboard.php');
            } else {
                // Admin vào thẳng trang Quản trị
                header('Location: admin/index.php');
            }
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng nhập - Student Hub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="/Web_Dashboard_Student/assets/style.css">
</head>
<body class="d-flex align-items-center" style="min-height:100vh">
    <div class="container" style="max-width:420px">
        <div class="glass-card p-5">
            <div class="text-center mb-4">
                <i class="bi bi-hexagon-fill text-primary fs-1" style="text-shadow: 0 0 20px rgba(124,58,237,0.8);"></i>
                <h4 class="mt-3 fw-bold text-main">STUDENT HUB</h4>
                <p class="text-muted small">Hệ thống mô phỏng quản lý sinh viên</p>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-danger py-2" style="background: rgba(239,68,68,0.2); border: 1px solid rgba(239,68,68,0.3); color: #f87171;">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form method="post">
                <div class="mb-3">
                    <label class="form-label text-muted small fw-bold">Mã sinh viên / Tài khoản Admin</label>
                    <input type="text" name="username" class="form-control form-control-glass" required autofocus>
                </div>
                <div class="mb-4">
                    <label class="form-label text-muted small fw-bold">Mật khẩu</label>
                    <input type="password" name="password" class="form-control form-control-glass" required>
                </div>
                <button type="submit" class="btn btn-primary w-100 py-2 fw-bold" style="background: #7c3aed; border: none; box-shadow: 0 0 15px rgba(124,58,237,0.5);">
                    Đăng nhập
                </button>
            </form>
        </div>
    </div>
</body>
</html>