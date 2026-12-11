<?php
require_once __DIR__ . '/../includes/auth.php';
require_login();
require_once __DIR__ . '/../config/db.php';

$studentId = $_SESSION['student_id'] ?? 0;

// Lấy danh sách điểm
$stmt = $pdo->prepare("
    SELECT g.*, s.subject_code, s.subject_name, s.credits 
    FROM grades g 
    JOIN subjects s ON s.id = g.subject_id 
    WHERE g.student_id = ?
    ORDER BY g.semester DESC, s.subject_code ASC
");
$stmt->execute([$studentId]);
$grades = $stmt->fetchAll();

// Tính điểm trung bình tích lũy (GPA hệ 10)
$totalCredits = 0;
$totalScore = 0;
foreach ($grades as $g) {
    if ($g['status'] == 'passed' && $g['final_score'] !== null) {
        $totalCredits += $g['credits'];
        $totalScore += ($g['final_score'] * $g['credits']);
    }
}
$gpa = $totalCredits > 0 ? round($totalScore / $totalCredits, 2) : 0;

include __DIR__ . '/../includes/header.php'; 
?>
<div class="d-flex">
    <?php include __DIR__ . '/../includes/sidebar.php'; ?>
    
    <main class="flex-grow-1 p-5">
        <h2 class="fw-bold mb-4">Kết Quả Học Tập</h2>

        <div class="row g-4 mb-5">
            <div class="col-md-6">
                <div class="glass-card p-4">
                    <div class="text-muted small fw-bold text-uppercase mb-2">Điểm Trung Bình Tích Lũy</div>
                    <div class="fs-1 fw-bold text-glow-yellow"><?= $gpa ?> <span class="fs-5 text-muted">/ 10</span></div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="glass-card p-4">
                    <div class="text-muted small fw-bold text-uppercase mb-2">Tổng Tín Chỉ Tích Lũy</div>
                    <div class="fs-1 fw-bold text-glow-green"><?= $totalCredits ?> <span class="fs-5 text-muted">tín chỉ</span></div>
                </div>
            </div>
        </div>

        <div class="glass-card p-4">
            <h5 class="mb-4 fw-bold"><i class="bi bi-bar-chart-fill text-primary me-2"></i>Bảng Điểm Chi Tiết</h5>
            <div class="table-responsive">
                <table class="table table-glass align-middle">
                    <thead>
                        <tr>
                            <th>Mã Môn</th><th>Tên Môn Học</th><th>Tín Chỉ</th><th>Điểm QT</th><th>Điểm Thi</th><th>Tổng Kết</th><th>Trạng Thái</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($grades as $row): ?>
                        <tr>
                            <td class="fw-bold"><?= htmlspecialchars($row['subject_code']) ?></td>
                            <td><?= htmlspecialchars($row['subject_name']) ?></td>
                            <td><?= $row['credits'] ?></td>
                            <td><?= $row['component_score'] ?? '-' ?></td>
                            <td><?= $row['final_score'] ?? '-' ?></td>
                            <td class="fw-bold <?= $row['status'] == 'passed' ? 'text-glow-green' : 'text-glow-red' ?>">
                                <?= $row['final_score'] ?? '-' ?>
                            </td>
                            <td>
                                <?php if($row['status'] == 'passed'): ?>
                                    <span class="badge bg-success bg-opacity-25 text-success border border-success">Đạt</span>
                                <?php elseif($row['status'] == 'failed'): ?>
                                    <span class="badge bg-danger bg-opacity-25 text-danger border border-danger">Rớt</span>
                                <?php else: ?>
                                    <span class="badge bg-warning bg-opacity-25 text-warning border border-warning">Đang học</span>
                                <?php endif; ?>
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