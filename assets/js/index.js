// Mostrar / ocultar botón back-to-top
const backTop = document.getElementById('backTop');
window.addEventListener('scroll', () => {
    backTop.style.display = window.scrollY > 400 ? 'flex' : 'none';
});

// Resaltar enlace activo en la navbar según scroll
const sections = document.querySelectorAll('section[id], body[id]');
const navLinks = document.querySelectorAll('.nav-link');

const observer = new IntersectionObserver(entries => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            navLinks.forEach(link => {
                link.classList.remove('active');
                if (link.getAttribute('href') === '#' + entry.target.id) {
                    link.classList.add('active');
                }
            });
        }
    });
}, { threshold: 0.4 });

sections.forEach(s => observer.observe(s));

// Header opaco al hacer scroll
const header = document.querySelector('.site-header');
window.addEventListener('scroll', () => {
    header.style.background = window.scrollY > 60
        ? 'rgba(10,10,10,0.98)'
        : 'rgba(10,10,10,0.92)';
});