// assets/js/main.js
document.addEventListener("DOMContentLoaded", function() {
    console.log("Trang web đã tải xong!");
    
    // Ví dụ: Tự động ẩn thông báo sau 3 giây
    setTimeout(() => {
        let alerts = document.querySelectorAll('.alert');
        alerts.forEach(alert => alert.style.display = 'none');
    }, 3000);
});