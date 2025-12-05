document.addEventListener('DOMContentLoaded', function () {
    // Mobile navbar toggle
    const menuBtn = document.querySelector('.menu-btn');
    const navLinks = document.querySelector('.nav-links');

    if(menuBtn) {
        menuBtn.addEventListener('click', () => {
            navLinks.classList.toggle('hidden');
        });
    }

    // Simple alert fadeout
    const alert = document.querySelector('.alert');
    if(alert) {
        setTimeout(() => {
            alert.style.display = 'none';
        }, 3000);
    }
});
