// --- 1. LOGIC CHUYỂN ĐỔI SÁNG/TỐI (VIEW TRANSITIONS API) ---

// Lấy theme hiện tại (mặc định là 'dark')
const currentTheme = localStorage.getItem('theme') || 'dark';
document.documentElement.setAttribute('data-theme', currentTheme);

// Hàm cập nhật Icon và Text trên nút bấm
function updateThemeButton(theme) {
    const icon = document.getElementById('theme-icon');
    const text = document.getElementById('theme-text');
    
    if (icon && text) {
        if (theme === 'light') {
            // Nếu đang ở Light Mode, hiện icon Mặt Trăng
            icon.className = 'bi bi-moon-stars-fill me-2 fs-5';
            text.innerText = 'Chế độ Tối';
        } else {
            // Nếu đang ở Dark Mode, hiện icon Mặt Trời
            icon.className = 'bi bi-sun-fill me-2 fs-5';
            text.innerText = 'Chế độ Sáng';
        }
    }
}

// Hàm chuyển đổi có hiệu ứng lan tỏa từ con trỏ chuột
function toggleTheme(event) {
    const newTheme = document.documentElement.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
    
    // Nếu trình duyệt không hỗ trợ (VD: Firefox cũ), chuyển đổi bình thường
    if (!document.startViewTransition) {
        document.documentElement.setAttribute('data-theme', newTheme);
        localStorage.setItem('theme', newTheme);
        updateThemeButton(newTheme);
        return;
    }

    // Lấy tọa độ click chuột
    const x = event.clientX;
    const y = event.clientY;
    // Tính bán kính để hình tròn phủ kín toàn bộ màn hình
    const endRadius = Math.hypot(
        Math.max(x, innerWidth - x),
        Math.max(y, innerHeight - y)
    );

    // Kích hoạt API View Transition
    const transition = document.startViewTransition(() => {
        document.documentElement.setAttribute('data-theme', newTheme);
        localStorage.setItem('theme', newTheme);
        updateThemeButton(newTheme);
    });

    // Tạo hiệu ứng hình tròn lan rộng (Clip-path)
    transition.ready.then(() => {
        const clipPath = [
            `circle(0px at ${x}px ${y}px)`,
            `circle(${endRadius}px at ${x}px ${y}px)`
        ];
        
        document.documentElement.animate(
            { clipPath: clipPath },
            {
                duration: 700, // Thời gian lan tỏa (0.7s)
                easing: 'ease-in-out',
                pseudoElement: '::view-transition-new(root)'
            }
        );
    });
}

// Kích hoạt icon đúng với theme đã lưu khi tải trang
document.addEventListener("DOMContentLoaded", () => {
    updateThemeButton(currentTheme);
});


// --- 2. LOGIC HIỆU ỨNG XÓA TAN RÃ (TIKTOK STYLE) ---
function dissolveRow(rowId) {
    const row = document.getElementById(rowId);
    if (!row) return;

    // Tìm thẻ chứa text cần tan rã (class .task-text)
    const textElement = row.querySelector('.task-text');
    
    if (textElement && typeof SplitType !== 'undefined') {
        // Tách từng chữ cái
        const text = new SplitType(textElement, { types: 'chars' });
        
        // Hiệu ứng phân rã
        text.chars.forEach((char) => {
            const x = (Math.random() - 0.5) * 150; 
            const y = (Math.random() * 50) + 30;   
            const rotate = (Math.random() - 0.5) * 180; 
            
            char.style.transitionDelay = `${Math.random() * 0.2}s`;
            
            setTimeout(() => {
                char.style.transform = `translate(${x}px, ${y}px) rotate(${rotate}deg) scale(0.5)`;
                char.style.opacity = '0';
            }, 10);
        });
    }

    // Ẩn cả dòng sau khi chữ đã rơi xong
    setTimeout(() => {
        row.style.transition = 'all 0.4s ease';
        row.style.opacity = '0';
        row.style.height = '0';
        row.style.padding = '0';
        setTimeout(() => row.remove(), 400);
    }, 600);
}