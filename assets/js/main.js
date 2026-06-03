const mobileMenuButton = document.querySelector('[data-mobile-menu-button]');
const mobileMenu = document.querySelector('[data-mobile-menu]');

if (mobileMenuButton && mobileMenu) {
    mobileMenuButton.addEventListener('click', () => {
        const isOpen = mobileMenuButton.getAttribute('aria-expanded') === 'true';
        mobileMenuButton.setAttribute('aria-expanded', String(!isOpen));
        mobileMenu.classList.toggle('hidden');
    });
}

const adminMenuButton = document.querySelector('[data-admin-menu-button]');
const adminMenu = document.querySelector('[data-admin-menu]');

if (adminMenuButton && adminMenu) {
    adminMenuButton.addEventListener('click', () => {
        const isOpen = adminMenuButton.getAttribute('aria-expanded') === 'true';
        adminMenuButton.setAttribute('aria-expanded', String(!isOpen));
        adminMenu.classList.toggle('hidden');
    });
}
