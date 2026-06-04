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
const adminMenuClose = document.querySelector('[data-admin-menu-close]');
const adminSidebar = document.querySelector('[data-admin-sidebar]');
const adminOverlay = document.querySelector('[data-admin-overlay]');

if (adminMenuButton && adminSidebar && adminOverlay) {
    const setAdminMenuOpen = (isOpen) => {
        adminMenuButton.setAttribute('aria-expanded', String(isOpen));

        if (adminMenuClose) {
            adminMenuClose.setAttribute('aria-expanded', String(isOpen));
        }

        adminSidebar.classList.toggle('is-open', isOpen);
        adminOverlay.classList.toggle('is-open', isOpen);
        document.body.classList.toggle('admin-menu-open', isOpen);
    };

    adminMenuButton.addEventListener('click', () => {
        const isOpen = adminMenuButton.getAttribute('aria-expanded') === 'true';
        setAdminMenuOpen(!isOpen);
    });

    adminOverlay.addEventListener('click', () => setAdminMenuOpen(false));

    if (adminMenuClose) {
        adminMenuClose.addEventListener('click', () => setAdminMenuOpen(false));
    }

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            setAdminMenuOpen(false);
        }
    });

    window.addEventListener('resize', () => {
        if (window.innerWidth >= 1024) {
            setAdminMenuOpen(false);
        }
    });
}
