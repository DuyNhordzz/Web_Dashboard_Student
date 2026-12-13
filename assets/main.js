// ==========================================
// 1. LOGIC CHUYỂN ĐỔI SÁNG/TỐI (VIEW TRANSITIONS API)
// ==========================================
const currentTheme = localStorage.getItem('theme') || 'dark';
document.documentElement.setAttribute('data-theme', currentTheme);

function updateThemeButton(theme) {
    const icon = document.getElementById('theme-icon');
    const text = document.getElementById('theme-text');
    
    if (icon && text) {
        if (theme === 'light') {
            icon.className = 'bi bi-moon-stars-fill me-2 fs-5';
            text.innerText = 'Chế độ Tối';
        } else {
            icon.className = 'bi bi-sun-fill me-2 fs-5';
            text.innerText = 'Chế độ Sáng';
        }
    }
}

function toggleTheme(event) {
    const newTheme = document.documentElement.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
    
    if (!document.startViewTransition) {
        document.documentElement.setAttribute('data-theme', newTheme);
        localStorage.setItem('theme', newTheme);
        updateThemeButton(newTheme);
        return;
    }

    const x = event.clientX;
    const y = event.clientY;
    const endRadius = Math.hypot(
        Math.max(x, innerWidth - x),
        Math.max(y, innerHeight - y)
    );

    const transition = document.startViewTransition(() => {
        document.documentElement.setAttribute('data-theme', newTheme);
        localStorage.setItem('theme', newTheme);
        updateThemeButton(newTheme);
    });

    transition.ready.then(() => {
        const clipPath = [
            `circle(0px at ${x}px ${y}px)`,
            `circle(${endRadius}px at ${x}px ${y}px)`
        ];
        
        document.documentElement.animate(
            { clipPath: clipPath },
            {
                duration: 700,
                easing: 'ease-in-out',
                pseudoElement: '::view-transition-new(root)'
            }
        );
    });
}

document.addEventListener("DOMContentLoaded", () => {
    updateThemeButton(currentTheme);
});

// ==========================================
// 2. HIỆU ỨNG XÓA TAN RÃ (TIKTOK STYLE)
// ==========================================
function dissolveRow(rowId) {
    const row = document.getElementById(rowId);
    if (!row) return;

    const textElement = row.querySelector('.task-text');
    
    if (textElement && typeof SplitType !== 'undefined') {
        const text = new SplitType(textElement, { types: 'chars' });
        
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

    setTimeout(() => {
        row.style.transition = 'all 0.4s ease';
        row.style.opacity = '0';
        row.style.height = '0';
        row.style.padding = '0';
        setTimeout(() => row.remove(), 400);
    }, 600);
}

// ==========================================
// 3. VẼ BIỂU ĐỒ (CHART.JS)
// ==========================================
document.addEventListener("DOMContentLoaded", function() {
    const ctx = document.getElementById('myChart');
    if (ctx) {
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Môn Đạt', 'Môn Rớt', 'Đang Học'],
                datasets: [{
                    data: [2, 0, 1], // Số liệu mẫu
                    backgroundColor: [
                        'rgba(52, 211, 153, 0.8)',
                        'rgba(248, 113, 113, 0.8)',
                        'rgba(251, 191, 36, 0.8)'
                    ],
                    borderColor: 'transparent',
                    borderWidth: 0,
                    hoverOffset: 10
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { color: '#94a3b8', font: { family: 'Inter', size: 14 } }
                    }
                },
                cutout: '70%'
            }
        });
    }
});