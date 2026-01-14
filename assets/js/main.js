// Header Scroll Effect
const header = document.getElementById('main-header');

window.addEventListener('scroll', () => {
    if (window.scrollY > 50) {
        header.classList.add('scrolled');
    } else {
        header.classList.remove('scrolled');
    }
});

// Mock Logic for "One-Click Checkout"
const buyButtons = document.querySelectorAll('.btn-primary');

buyButtons.forEach(btn => {
    btn.addEventListener('click', (e) => {
        e.preventDefault();
        const originalText = btn.innerHTML;
        
        // Simulate processing
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
        
        setTimeout(() => {
            btn.innerHTML = '<i class="fas fa-check"></i> تم';
            btn.style.background = 'var(--success)';
            
            setTimeout(() => {
                btn.innerHTML = originalText;
                btn.style.background = 'var(--accent-blue)';
            }, 2000);
        }, 1000);
    });
});
