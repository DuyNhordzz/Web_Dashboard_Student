<?php
require_once __DIR__ . '/../includes/auth.php';
require_login();
require_once __DIR__ . '/../config/db.php';

$studentId = $_SESSION['student_id'] ?? 0;

// Lấy dữ liệu thống kê
$stmt = $pdo->prepare("SELECT COUNT(DISTINCT subject_id) FROM grades WHERE student_id = ?");
$stmt->execute([$studentId]);
$totalSubjects = $stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT COALESCE(SUM(s.credits),0) FROM grades g JOIN subjects s ON s.id = g.subject_id WHERE g.student_id = ? AND g.status = 'passed'");
$stmt->execute([$studentId]);
$credits = $stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT ROUND(AVG(final_score),2) FROM grades WHERE student_id = ? AND final_score IS NOT NULL");
$stmt->execute([$studentId]);
$avg = $stmt->fetchColumn() ?: 0;

$stmt = $pdo->prepare("SELECT COALESCE(SUM(amount - paid_amount),0) FROM tuition WHERE student_id = ? AND status <> 'paid'");
$stmt->execute([$studentId]);
$debt = $stmt->fetchColumn();

// Lấy lịch sắp tới
$stmt = $pdo->prepare("
    SELECT s.study_date, s.start_time, s.end_time, cs.room, cs.lecturer, sub.subject_name, sub.subject_code
    FROM schedules s
    JOIN class_sections cs ON cs.id = s.class_section_id
    JOIN subjects sub ON sub.id = cs.subject_id
    WHERE s.study_date >= CURDATE()
    ORDER BY s.study_date, s.start_time
    LIMIT 5
");
$stmt->execute();
$upcoming = $stmt->fetchAll();

include __DIR__ . '/../includes/header.php'; 
?>

<div class="d-flex">
    <?php include __DIR__ . '/../includes/sidebar.php'; ?>
    
    <main class="flex-grow-1 p-4">
        <h3 class="fw-bold">Xin chào, <?= htmlspecialchars($_SESSION['full_name'] ?? $_SESSION['username']) ?> 👋</h3>
        <p class="text-muted">Mã SV: <?= htmlspecialchars($_SESSION['student_code'] ?? '') ?></p>

        <!-- 4 THẺ THỐNG KÊ -->
        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <div class="card shadow-sm border-0 border-start border-primary border-4">
                    <div class="card-body">
                        <div class="text-muted small fw-bold">Môn đang học</div>
                        <div class="fs-3 fw-bold text-primary"><?= (int)$totalSubjects ?></div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card shadow-sm border-0 border-start border-success border-4">
                    <div class="card-body">
                        <div class="text-muted small fw-bold">Tín chỉ tích lũy</div>
                        <div class="fs-3 fw-bold text-success"><?= (int)$credits ?></div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card shadow-sm border-0 border-start border-warning border-4">
                    <div class="card-body">
                        <div class="text-muted small fw-bold">Điểm TB</div>
                        <div class="fs-3 fw-bold text-warning"><?= htmlspecialchars($avg) ?></div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card shadow-sm border-0 border-start border-danger border-4">
                    <div class="card-body">
                        <div class="text-muted small fw-bold">Học phí còn lại</div>
                        <div class="fs-4 fw-bold text-danger"><?= number_format($debt, 0, ',', '.') ?> đ</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- BẢNG LỊCH HỌC -->
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white fw-bold py-3">
                <i class="bi bi-calendar-event text-primary me-2"></i>Lịch học sắp tới
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr><th class="ps-4">Ngày</th><th>Giờ</th><th>Môn học</th><th>Phòng</th><th>Giảng viên</th></tr>
                    </thead>
                    <tbody>
                    <?php foreach ($upcoming as $row): ?>
                        <tr>
                            <td class="ps-4"><?= date('d/m/Y', strtotime($row['study_date'])) ?></td>
                            <td><?= substr($row['start_time'],0,5) ?> - <?= substr($row['end_time'],0,5) ?></td>
                            <td><span class="badge bg-secondary me-1"><?= htmlspecialchars($row['subject_code']) ?></span> <?= htmlspecialchars($row['subject_name']) ?></td>
                            <td><?= htmlspecialchars($row['room']) ?></td>
                            <td><?= htmlspecialchars($row['lecturer']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (!$upcoming): ?>
                        <tr><td colspan="5" class="text-center text-muted py-4">Không có lịch học sắp tới.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>