<?php
require_once __DIR__ . '/../includes/auth.php';
require_login();
require_once __DIR__ . '/../config/db.php';

// Lấy danh sách thông báo
$stmt = $pdo->query("SELECT * FROM notifications ORDER BY created_at DESC");
$notifications = $stmt->fetchAll();

include __DIR__ . '/../includes/header.php'; 
?>
<div class="d-flex">
    <?php include __DIR__ . '/../includes/sidebar.php'; ?>
    
    <main class="flex-grow-1 p-5">
        <h2 class="fw-bold mb-4">Trung Tâm Thông Báo</h2>

        <div class="row g-3">
            <?php foreach ($notifications as $row): ?>
                <div class="col-12" id="noti-<?= $row['id'] ?>">
                    <div class="glass-card p-4 d-flex justify-content-between align-items-center">
                        <div>
                            <div class="d-flex align-items-center mb-2">
                                <span class="badge bg-primary bg-opacity-25 text-primary border border-primary me-3"><?= strtoupper($row['category']) ?></span>
                                <small class="text-muted"><i class="bi bi-clock me-1"></i><?= date('d/m/Y H:i', strtotime($row['created_at'])) ?></small>
                            </div>
                            <!-- Class task-text dùng cho hiệu ứng tan rã -->
                            <h5 class="fw-bold text-light mb-1 task-text"><?= htmlspecialchars($row['title']) ?></h5>
                            <p class="text-muted mb-0"><?= htmlspecialchars($row['content']) ?></p>
                        </div>
                        <button class="btn btn-outline-danger border-0 ms-3 fs-4" onclick="dissolveRow('noti-<?= $row['id'] ?>')">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                </div>
            <?php endforeach; ?>
            
            <?php if(!$notifications): ?>
                <div class="col-12 text-center text-muted py-5">
                    <i class="bi bi-bell-slash fs-1 opacity-50 d-block mb-3"></i>
                    <h5>Không có thông báo nào!</h5>
                </div>
            <?php endif; ?>
        </div>
    </main>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>