<?php
$current = basename($_SERVER['PHP_SELF']);
$menus = [
    ['dashboard.php',     'Dashboard',      'bi-speedometer2'],
    ['schedule.php',      'Lịch học',       'bi-calendar'],
    ['grades.php',        'Kết quả',        'bi-bar-chart'],
    ['tuition.php',       'Học phí',        'bi-cash-coin'],
    ['notifications.php', 'Thông báo',      'bi-bell'],
    ['profile.php',       'Hồ sơ',          'bi-person'],
];
?>
<aside class="sidebar p-3 text-white" style="width:250px; flex-shrink: 0;">
    <h5 class="mb-4 fw-bold"><i class="bi bi-mortarboard-fill me-2"></i>Student Hub</h5>
    <ul class="nav flex-column">
        <?php foreach ($menus as [$file, $label, $icon]): ?>
            <li class="nav-item mb-2">
                <a class="nav-link text-white <?= $current===$file ? 'bg-white bg-opacity-25 rounded fw-bold' : '' ?>"
                   href="<?= $file ?>">
                    <i class="bi <?= $icon ?> me-2"></i> <?= $label ?>
                </a>
            </li>
        <?php endforeach; ?>
        
        <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
            <li class="nav-item mt-3"><small class="text-white-50">QUẢN TRỊ</small></li>
            <li class="nav-item">
                <a class="nav-link text-white" href="../admin/index.php">
                    <i class="bi bi-shield-lock me-2"></i> Quản trị
                </a>
            </li>
        <?php endif; ?>
    </ul>
    
    <hr class="text-white-50 mt-4">
    <a class="nav-link text-white bg-danger bg-opacity-75 rounded text-center" href="../logout.php">
        <i class="bi bi-box-arrow-right me-2"></i> Đăng xuất
    </a>
</aside>