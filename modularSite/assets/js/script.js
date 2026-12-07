
// RESPONSIVE MOBILE NAVIGATION

const menuToggle = document.querySelector('.menu-toggle');
const siteNav = document.querySelector('.site-nav');

if (menuToggle && siteNav) {
    menuToggle.addEventListener('click', () => {
        const open = siteNav.classList.toggle('is-open');
        menuToggle.setAttribute('aria-expanded', String(open));
    });
}

// CURRENT PAGE NAVIGATION

const currentPage = document.body.dataset.page;

document.querySelectorAll('.site-nav a[data-page]').forEach(link => {
    if (link.dataset.page === currentPage) {
        link.classList.add('active');
        link.setAttribute('aria-current', 'page');
    }
});

// CUSTOM HOMEPAGE SLIDESHOW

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

    if (status) {
        status.textContent =
            `${String(currentSlide + 1).padStart(2, '0')} / ${String(slides.length).padStart(2, '0')}`;
    }
}

if (slides.length) {
    showSlide(0);

    if (prevButton) {
        prevButton.addEventListener('click', () => showSlide(currentSlide - 1));
    }

    if (nextButton) {
        nextButton.addEventListener('click', () => showSlide(currentSlide + 1));
    }
}

// Contact Form Preview

const contactForm = document.querySelector('#contact-form');

if (contactForm) {
    contactForm.addEventListener('submit', event => {
        event.preventDefault();

        const message = document.querySelector('#form-message');

        if (message) {
            message.textContent =
                'Form preview only: no email has been sent yet. PHP processing will be added later.';
        }
    });
}

// Animated Park Explorer

const explorer = document.querySelector('.explorer-track');

if (explorer) {
    const marker = document.querySelector('#explorer-marker');
    const stops = Array.from(
        explorer.querySelectorAll('.explorer-stop')
    );
    const explorerStatus = document.querySelector('#explorer-status');

    let activeStop = 0;

    function moveExplorer() {
        if (!marker || !stops.length) return;

        const currentStop = stops[activeStop];

        stops.forEach((stop, index) => {
            stop.classList.toggle('active', index === activeStop);
        });

        // Calculate the marker position relative to the route.
        const trackRect = explorer.getBoundingClientRect();
        const stopRect = currentStop.getBoundingClientRect();

        if (window.innerWidth <= 600) {
            marker.style.left =
                `${stopRect.left - trackRect.left + 8}px`;

            marker.style.top =
                `${stopRect.top - trackRect.top}px`;
        } else {
            marker.style.left =
                `${stopRect.left - trackRect.left + stopRect.width / 2}px`;

            marker.style.top = '12px';
        }

        // Update the accessible status message.
        const heading = currentStop.querySelector('h3');

        if (explorerStatus && heading) {
            explorerStatus.textContent =
                `Now exploring: ${heading.textContent}`;
        }

        // Move to the next stop.
        activeStop = (activeStop + 1) % stops.length;

        // Repeat the animation every three seconds.
        setTimeout(moveExplorer, 3000);
    }

    // Start the animation.
    moveExplorer();
}
