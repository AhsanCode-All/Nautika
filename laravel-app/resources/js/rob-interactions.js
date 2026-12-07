/* NAUTIKA - Navbar Scroll Interaction */

(() => {
    const initNavbar = () => {
        const header = document.querySelector('header.sticky.top-0');

        if (!header) return;

        let ticking = false;

        const onScroll = () => {
            if (ticking) return;

            ticking = true;

            requestAnimationFrame(() => {
                header.classList.toggle('rob-scrolled', window.scrollY > 12);
                ticking = false;
            });
        };

        window.addEventListener('scroll', onScroll, { passive: true });

        // Periksa posisi scroll saat halaman pertama kali dibuka
        onScroll();
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initNavbar);
    } else {
        initNavbar();
    }
})();