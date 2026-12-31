document.addEventListener('DOMContentLoaded', () => {
    // Public mobile navigation toggle
    const menuToggle = document.getElementById('mobile-menu-toggle');
    const mobileMenu = document.getElementById('mobile-menu');
    const menuOpenIcon = document.getElementById('menu-open-icon');
    const menuCloseIcon = document.getElementById('menu-close-icon');

    if (menuToggle && mobileMenu) {
        menuToggle.addEventListener('click', () => {
            const isHidden = mobileMenu.classList.contains('hidden');
            mobileMenu.classList.toggle('hidden', !isHidden);
            menuToggle.setAttribute('aria-expanded', String(isHidden));
            if (menuOpenIcon && menuCloseIcon) {
                menuOpenIcon.classList.toggle('hidden', isHidden);
                menuCloseIcon.classList.toggle('hidden', !isHidden);
            }
        });
    }

    // Admin mobile sidebar drawer
    const adminSidebarToggle = document.getElementById('admin-sidebar-toggle');
    const adminSidebar = document.getElementById('admin-sidebar');
    const adminBackdrop = document.getElementById('admin-sidebar-backdrop');

    if (adminSidebarToggle && adminSidebar && adminBackdrop) {
        const toggleSidebar = (open) => {
            adminSidebar.classList.toggle('-translate-x-full', !open);
            adminBackdrop.classList.toggle('hidden', !open);
        };

        adminSidebarToggle.addEventListener('click', () => {
            const isClosed = adminSidebar.classList.contains('-translate-x-full');
            toggleSidebar(isClosed);
        });

        adminBackdrop.addEventListener('click', () => toggleSidebar(false));
    }

    // Live image preview on file inputs
    document.querySelectorAll('input[type="file"][data-preview-target]').forEach((input) => {
        input.addEventListener('change', () => {
            const targetId = input.getAttribute('data-preview-target');
            const previewEl = targetId ? document.getElementById(targetId) : null;
            const file = input.files?.[0];
            if (!previewEl || !file) return;

            const reader = new FileReader();
            reader.onload = (e) => {
                if (typeof e.target?.result === 'string') {
                    previewEl.src = e.target.result;
                    previewEl.classList.remove('hidden');
                }
            };
            reader.readAsDataURL(file);
        });
    });

    // Smooth scroll-reveal animations
    const revealEls = document.querySelectorAll('.silake-reveal');
    if (revealEls.length > 0 && 'IntersectionObserver' in window) {
        const observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.08, rootMargin: '0px 0px -24px 0px' }
        );

        revealEls.forEach((el) => observer.observe(el));
    } else {
        revealEls.forEach((el) => el.classList.add('is-visible'));
    }
});
