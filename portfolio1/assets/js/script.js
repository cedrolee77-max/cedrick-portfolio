const nav = document.getElementById('siteNav');
window.addEventListener('scroll', () => nav.classList.toggle('nav-scrolled', window.scrollY > 32));
document.querySelectorAll('#mainNav .nav-link').forEach(link => link.addEventListener('click', () => bootstrap.Collapse.getInstance(document.getElementById('mainNav'))?.hide()));
