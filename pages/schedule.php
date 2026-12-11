<?php
require_once __DIR__ . '/../includes/auth.php';
require_login();
require_once __DIR__ . '/../config/db.php';

// Xử lý chuyển tuần
$weekOffset = isset($_GET['week']) ? (int)$_GET['week'] : 0;
$today = date('Y-m-d');
$monday = date('Y-m-d', strtotime('monday this week', strtotime($today)));
$startOfWeek = date('Y-m-d', strtotime("$weekOffset week", strtotime($monday)));
$endOfWeek = date('Y-m-d', strtotime('+6 days', strtotime($startOfWeek)));

// Lấy dữ liệu
$stmt = $pdo->prepare("
    SELECT s.study_date, s.start_time, s.end_time, cs.room, cs.lecturer, sub.subject_name, sub.subject_code
    FROM schedules s
    JOIN class_sections cs ON cs.id = s.class_section_id
    JOIN subjects sub ON sub.id = cs.subject_id
    WHERE s.study_date BETWEEN ? AND ?
    ORDER BY s.study_date ASC, s.start_time ASC
");
$stmt->execute([$startOfWeek, $endOfWeek]);
$schedules = $stmt->fetchAll();

$groupedSchedules = [];
foreach ($schedules as $row) {
    $groupedSchedules[$row['study_date']][] = $row;
}

$daysOfWeek = ['Monday' => 'Thứ 2', 'Tuesday' => 'Thứ 3', 'Wednesday' => 'Thứ 4', 'Thursday' => 'Thứ 5', 'Friday' => 'Thứ 6', 'Saturday' => 'Thứ 7', 'Sunday' => 'Chủ Nhật'];

include __DIR__ . '/../includes/header.php'; 
?>

<div class="d-flex">
    <?php include __DIR__ . '/../includes/sidebar.php'; ?>
    
    <main class="flex-grow-1 p-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold mb-0">Lịch Học Tuần</h2>
            <div class="btn-group glass-card p-1">
                <a href="?week=<?= $weekOffset - 1 ?>" class="btn btn-outline-primary border-0"><i class="bi bi-chevron-left"></i> Tuần trước</a>
                <a href="?week=0" class="btn btn-primary border-0">Tuần này</a>
                <a href="?week=<?= $weekOffset + 1 ?>" class="btn btn-outline-primary border-0">Tuần sau <i class="bi bi-chevron-right"></i></a>
            </div>
        </div>

        <div class="glass-card p-3 mb-4 text-center">
            <i class="bi bi-calendar-event text-primary me-2"></i> Đang xem từ <b><?= date('d/m/Y', strtotime($startOfWeek)) ?></b> đến <b><?= date('d/m/Y', strtotime($endOfWeek)) ?></b>
        </div>

        <div class="row g-4">
            <?php for ($i = 0; $i < 7; $i++): 
                $currentDate = date('Y-m-d', strtotime("+$i days", strtotime($startOfWeek)));
                $dayNameEn = date('l', strtotime($currentDate));
                $dayNameVi = $daysOfWeek[$dayNameEn];
                $isToday = ($currentDate === $today);
            ?>
                <div class="col-md-6 col-xl-4">
                    <div class="glass-card h-100 p-0" style="<?= $isToday ? 'border: 1px solid #7c3aed; box-shadow: 0 0 15px rgba(124,58,237,0.3);' : '' ?>">
                        <div class="p-3 border-bottom" style="border-color: var(--glass-border) !important;">
                            <h5 class="mb-0 fw-bold <?= $isToday ? 'text-glow-purple' : '' ?>">
                                <?= $dayNameVi ?> - <?= date('d/m', strtotime($currentDate)) ?>
                                <?php if($isToday): ?><span class="badge bg-primary ms-2">Hôm nay</span><?php endif; ?>
                            </h5>
                        </div>
                        <div class="p-3">
                            <?php if (isset($groupedSchedules[$currentDate])): ?>
                                <?php foreach ($groupedSchedules[$currentDate] as $schedule): ?>
                                    <div class="p-3 mb-3 rounded" style="background: var(--glass-bg); border: 1px solid var(--glass-border);">
                                        <div class="fw-bold text-primary mb-2"><?= htmlspecialchars($schedule['subject_code']) ?> - <?= htmlspecialchars($schedule['subject_name']) ?></div>
                                        <div class="small text-muted mb-1"><i class="bi bi-clock me-1"></i> <?= substr($schedule['start_time'],0,5) ?> - <?= substr($schedule['end_time'],0,5) ?></div>
                                        <div class="small text-muted mb-1"><i class="bi bi-geo-alt me-1"></i> Phòng: <?= htmlspecialchars($schedule['room']) ?></div>
                                        <div class="small text-muted"><i class="bi bi-person me-1"></i> GV: <?= htmlspecialchars($schedule['lecturer']) ?></div>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="text-center text-muted small py-4">
                                    <i class="bi bi-cup-hot fs-3 d-block mb-2 opacity-50"></i> Trống lịch
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endfor; ?>
        </div>
    </main>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>