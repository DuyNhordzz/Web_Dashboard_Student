<?php
require_once __DIR__ . '/../includes/auth.php';
require_login();
require_once __DIR__ . '/../config/db.php';

$studentId = $_SESSION['student_id'] ?? 0;

// Lấy dữ liệu
$stmt = $pdo->prepare("SELECT COUNT(DISTINCT subject_id) FROM grades WHERE student_id = ?");
$stmt->execute([$studentId]); $totalSubjects = $stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT COALESCE(SUM(s.credits),0) FROM grades g JOIN subjects s ON s.id = g.subject_id WHERE g.student_id = ? AND g.status = 'passed'");
$stmt->execute([$studentId]); $credits = $stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT ROUND(AVG(final_score),2) FROM grades WHERE student_id = ? AND final_score IS NOT NULL");
$stmt->execute([$studentId]); $avg = $stmt->fetchColumn() ?: 0;

$stmt = $pdo->prepare("SELECT COALESCE(SUM(amount - paid_amount),0) FROM tuition WHERE student_id = ? AND status <> 'paid'");
$stmt->execute([$studentId]); $debt = $stmt->fetchColumn();

$stmt = $pdo->prepare("
    SELECT s.id, s.study_date, s.start_time, s.end_time, cs.room, cs.lecturer, sub.subject_name
    FROM schedules s JOIN class_sections cs ON cs.id = s.class_section_id JOIN subjects sub ON sub.id = cs.subject_id
    WHERE s.study_date >= CURDATE() ORDER BY s.study_date, s.start_time LIMIT 5
");
$stmt->execute(); $upcoming = $stmt->fetchAll();

include __DIR__ . '/../includes/header.php'; 
?>

<div class="d-flex">
    <?php include __DIR__ . '/../includes/sidebar.php'; ?>
    
    <main class="flex-grow-1 p-5">
        <div class="d-flex justify-content-between align-items-center mb-5">
            <div>
                <h2 class="fw-bold mb-1">Xin chào, <?= htmlspecialchars($_SESSION['full_name'] ?? $_SESSION['username']) ?> 👋</h2>
                <p class="text-muted">Chào mừng bạn trở lại với không gian học tập.</p>
            </div>
            <div class="glass-card p-3 d-flex align-items-center" style="min-width: 200px;">
                <i class="bi bi-person-circle fs-2 me-3 text-primary"></i>
                <div>
                    <div class="fw-bold text-white"><?= htmlspecialchars($_SESSION['student_code'] ?? '') ?></div>
                    <div class="small text-muted">Sinh viên</div>
                </div>
            </div>
        </div>

        <!-- 4 Thẻ Thống Kê Kính Mờ -->
        <div class="row g-4 mb-5">
            <div class="col-md-3">
                <div class="glass-card p-4 h-100">
                    <div class="text-muted small fw-bold mb-2 text-uppercase">Môn đang học</div>
                    <div class="fs-2 fw-bold text-glow-purple"><?= (int)$totalSubjects ?></div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="glass-card p-4 h-100">
                    <div class="text-muted small fw-bold mb-2 text-uppercase">Tín chỉ tích lũy</div>
                    <div class="fs-2 fw-bold text-glow-green"><?= (int)$credits ?></div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="glass-card p-4 h-100">
                    <div class="text-muted small fw-bold mb-2 text-uppercase">Điểm Trung Bình</div>
                    <div class="fs-2 fw-bold text-glow-yellow"><?= htmlspecialchars($avg) ?></div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="glass-card p-4 h-100">
                    <div class="text-muted small fw-bold mb-2 text-uppercase">Học phí còn lại</div>
                    <div class="fs-3 fw-bold text-glow-red"><?= number_format($debt, 0, ',', '.') ?> đ</div>
                </div>
            </div>
        </div>

        <!-- Bảng Lịch Học Kính Mờ -->
        <div class="glass-card p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="mb-0 fw-bold text-white"><i class="bi bi-calendar-event me-2 text-primary"></i>Lịch học sắp tới</h5>
            </div>
            <div class="table-responsive">
                <table class="table table-glass align-middle">
                    <thead>
                        <tr>
                            <th>Ngày</th><th>Thời gian</th><th>Môn học</th><th>Phòng</th><th>Giảng viên</th><th></th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($upcoming as $row): ?>
                        <tr id="row-<?= $row['id'] ?>">
                            <td><?= date('d/m/Y', strtotime($row['study_date'])) ?></td>
                            <td><span class="badge bg-dark border border-secondary text-light"><?= substr($row['start_time'],0,5) ?> - <?= substr($row['end_time'],0,5) ?></span></td>
                            <td class="fw-bold text-light task-text"><?= htmlspecialchars($row['subject_name']) ?></td>
                            <td><?= htmlspecialchars($row['room']) ?></td>
                            <td class="text-muted"><?= htmlspecialchars($row['lecturer']) ?></td>
                            <td class="text-end">
                                <!-- Nút Xóa test hiệu ứng tan rã -->
                                <button class="btn btn-sm btn-outline-danger border-0" onclick="dissolveRow('row-<?= $row['id'] ?>')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>