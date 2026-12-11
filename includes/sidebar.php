<?php
$current = basename($_SERVER['PHP_SELF']);
$menus = [
    ['dashboard.php',     'Dashboard',      'bi-grid-1x2-fill'],
    ['schedule.php',      'Lịch học',       'bi-calendar3'],
    ['grades.php',        'Kết quả',        'bi-bar-chart-fill'],
    ['tuition.php',       'Học phí',        'bi-wallet2'],
    ['notifications.php', 'Thông báo',      'bi-bell-fill'],
    ['profile.php',       'Hồ sơ',          'bi-person-fill'],
];
?>
<aside class="sidebar-glass p-4 d-flex flex-column">
    <h4 class="mb-5 fw-bold text-white text-center" style="letter-spacing: 1px;">
        <i class="bi bi-hexagon-fill text-primary" style="text-shadow: 0 0 15px rgba(124,58,237,0.8);"></i> STUDENT HUB
    </h4>
    
    <ul class="nav flex-column flex-grow-1">
        <?php foreach ($menus as [$file, $label, $icon]): ?>
            <li class="nav-item">
                <a class="nav-link py-3 px-3 <?= $current===$file ? 'active fw-bold' : '' ?>" href="<?= $file ?>">
                    <i class="bi <?= $icon ?> me-3 fs-5"></i> <?= $label ?>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
    
    <!-- Nút chuyển đổi Sáng/Tối (Đã tích hợp hiệu ứng lan tỏa) -->
    <button class="btn btn-outline-secondary w-100 mb-3 d-flex align-items-center justify-content-center py-2 mt-auto" 
            onclick="toggleTheme(event)" 
            style="border-radius: 12px; border-color: var(--glass-border); color: var(--text-main); position: relative; overflow: hidden;">
        <i id="theme-icon" class="bi bi-sun-fill me-2 fs-5"></i> 
        <span id="theme-text" class="fw-bold">Chế độ Sáng</span>
    </button>

    <a class="nav-link py-3 px-3 text-danger" href="../logout.php">
        <i class="bi bi-box-arrow-right me-3 fs-5"></i> Đăng xuất
    </a>
</aside>