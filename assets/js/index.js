// Mostrar / ocultar botón back-to-top
const backTop = document.getElementById('backTop');
const footer = document.querySelector('.site-footer');
if (backTop && footer) {
    const observer = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            backTop.style.display = entry.isIntersecting ? 'flex' : 'none';
        });
    }, { threshold: 0.1 });
    observer.observe(footer);
}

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

