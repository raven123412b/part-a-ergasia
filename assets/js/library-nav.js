const compactNavbar = window.matchMedia('(width < 1024px)');
const libraryMenuToggle = document.querySelector('[data-library-menu-toggle]');

if (libraryMenuToggle) {
    const menu = document.getElementById(libraryMenuToggle.getAttribute('aria-controls'));

    const setMenuOpen = (open) => {
        menu.classList.toggle('is-active', open);
        libraryMenuToggle.classList.toggle('is-active', open);
        libraryMenuToggle.setAttribute('aria-expanded', String(open));
    };

    libraryMenuToggle.addEventListener('click', () => {
        setMenuOpen(!menu.classList.contains('is-active'));
    });

    menu.addEventListener('click', (event) => {
        if (event.target.closest('a, [data-auth-form]')) setMenuOpen(false);
    });

    compactNavbar.addEventListener('change', () => setMenuOpen(false));

    document.addEventListener('click', (event) => {
        if (!event.target.closest('.library-nav')) setMenuOpen(false);
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && menu.classList.contains('is-active')) {
            setMenuOpen(false);
            libraryMenuToggle.focus();
        }
    });
}

const dashboardToggle = document.querySelector('[data-dashboard-toggle]');

if (dashboardToggle) {
    const drawer = document.getElementById(dashboardToggle.getAttribute('aria-controls'));
    const scrim = document.querySelector('.dashboard-scrim');
    const main = document.querySelector('.dashboard-main');
    const root = document.documentElement;

    const setDrawerOpen = (open, restoreFocus = false) => {
        root.classList.toggle('has-dashboard-drawer', open);
        dashboardToggle.classList.toggle('is-active', open);
        dashboardToggle.setAttribute('aria-expanded', String(open));
        drawer.inert = compactNavbar.matches && !open;
        scrim.hidden = !open;
        main.inert = open;

        if (open) {
            drawer.querySelector('[aria-current="page"]').focus();
        } else if (restoreFocus) {
            dashboardToggle.focus();
        }
    };

    setDrawerOpen(false);

    dashboardToggle.addEventListener('click', () => {
        setDrawerOpen(!root.classList.contains('has-dashboard-drawer'));
    });

    scrim.addEventListener('click', () => setDrawerOpen(false, true));

    drawer.addEventListener('click', (event) => {
        if (compactNavbar.matches && event.target.closest('a')) setDrawerOpen(false);
    });

    compactNavbar.addEventListener('change', () => setDrawerOpen(false));

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && root.classList.contains('has-dashboard-drawer')) {
            setDrawerOpen(false, true);
        }
    });
}
