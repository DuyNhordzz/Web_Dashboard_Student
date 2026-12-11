<?php
require_once __DIR__ . '/../includes/auth.php';
require_login();
require_once __DIR__ . '/../config/db.php';

$studentId = $_SESSION['student_id'] ?? 0;

$stmt = $pdo->prepare("SELECT * FROM tuition WHERE student_id = ? ORDER BY semester DESC");
$stmt->execute([$studentId]);
$tuitions = $stmt->fetchAll();

$totalAmount = 0; $totalPaid = 0;
foreach ($tuitions as $t) {
    $totalAmount += $t['amount'];
    $totalPaid += $t['paid_amount'];
}
$debt = $totalAmount - $totalPaid;

include __DIR__ . '/../includes/header.php'; 
?>
<div class="d-flex">
    <?php include __DIR__ . '/../includes/sidebar.php'; ?>
    
    <main class="flex-grow-1 p-5">
        <h2 class="fw-bold mb-4">Thông Tin Học Phí</h2>

        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <div class="glass-card p-4">
                    <div class="text-muted small fw-bold text-uppercase mb-2">Tổng Học Phí</div>
                    <div class="fs-3 fw-bold text-white"><?= number_format($totalAmount, 0, ',', '.') ?> đ</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="glass-card p-4">
                    <div class="text-muted small fw-bold text-uppercase mb-2">Đã Thanh Toán</div>
                    <div class="fs-3 fw-bold text-glow-green"><?= number_format($totalPaid, 0, ',', '.') ?> đ</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="glass-card p-4">
                    <div class="text-muted small fw-bold text-uppercase mb-2">Còn Nợ Lại</div>
                    <div class="fs-3 fw-bold text-glow-red"><?= number_format($debt, 0, ',', '.') ?> đ</div>
                </div>
            </div>
        </div>

        <div class="glass-card p-4">
            <h5 class="mb-4 fw-bold"><i class="bi bi-receipt text-primary me-2"></i>Chi Tiết Các Khoản Thu</h5>
            <div class="table-responsive">
                <table class="table table-glass align-middle">
                    <thead>
                        <tr>
                            <th>Học Kỳ</th><th>Số Tiền</th><th>Đã Đóng</th><th>Còn Lại</th><th>Trạng Thái</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($tuitions as $row): ?>
                        <tr>
                            <td class="fw-bold"><?= htmlspecialchars($row['semester']) ?></td>
                            <td><?= number_format($row['amount'], 0, ',', '.') ?> đ</td>
                            <td class="text-glow-green"><?= number_format($row['paid_amount'], 0, ',', '.') ?> đ</td>
                            <td class="text-glow-red"><?= number_format($row['amount'] - $row['paid_amount'], 0, ',', '.') ?> đ</td>
                            <td>
                                <?php if($row['status'] == 'paid'): ?>
                                    <span class="badge bg-success bg-opacity-25 text-success border border-success">Đã đóng đủ</span>
                                <?php elseif($row['status'] == 'unpaid'): ?>
                                    <span class="badge bg-danger bg-opacity-25 text-danger border border-danger">Chưa đóng</span>
                                <?php else: ?>
                                    <span class="badge bg-warning bg-opacity-25 text-warning border border-warning">Đóng một phần</span>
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