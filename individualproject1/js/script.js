//Responsive mobile navigation
const menuToggle = document.querySelector('.menu-toggle');
const siteNav = document.querySelector('.site-nav');
if (menuToggle && siteNav) {
    menuToggle.addEventListener('click', () => {
        const open = siteNav.classList.toggle('is-open');
        menuToggle.setAttribute('aria-expanded', String(open));
    });
}

const currentPage = document.body.dataset.page;
document.querySelectorAll('.site-nav a[data-page]').forEach(link => {
    if (link.dataset.page === currentPage) {
        link.classList.add('active');
        link.setAttribute('aria-current', 'page');
    }
});
//Custom homepage slideshow
const slides = Array.from(document.querySelectorAll('.slide'));
const prevButton = document.querySelector('#slide-prev');
const nextButton = document.querySelector('#slide-next');
const status = document.querySelector('#slide-status');
let currentSlide = 0;
function showSlide(index) {
    if (!slides.length) return;
    currentSlide = (index + slides.length) % slides.length;
    slides.forEach((slide, i) => {
        slide.classList.toggle('active', i === currentSlide);
        slide.setAttribute('aria-hidden', String(i !== currentSlide));
    });
    if (status) status.textContent = `${String(currentSlide + 1).padStart(2, '0')} / ${String(slides.length).padStart(2, '0')}`;
}
if (slides.length) {
    showSlide(0);
    if (prevButton) prevButton.addEventListener('click', () => showSlide(currentSlide - 1));
    if (nextButton) nextButton.addEventListener('click', () => showSlide(currentSlide + 1));
}

const contactForm = document.querySelector('#contact-form');
if (contactForm) {
    contactForm.addEventListener('submit', event => {
        event.preventDefault();
        const message = document.querySelector('#form-message');
        if (message) message.textContent = 'Form preview only: no email has been sent yet. PHP processing will be added later.';
    });
}
