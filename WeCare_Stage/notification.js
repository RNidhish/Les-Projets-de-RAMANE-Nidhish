// Optional: Remove element from DOM after animation
document.addEventListener('DOMContentLoaded', function() {
    setTimeout(function() {
        const notifications = document.querySelectorAll('.notification');
        notifications.forEach(notification => {
            notification.addEventListener('animationend', function(e) {
                if (e.animationName === 'fadeOut') {
                    notification.remove();
                }
            });
        });
    }, 100);
});