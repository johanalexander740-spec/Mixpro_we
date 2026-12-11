document.addEventListener('DOMContentLoaded', () => {
    const navigation = document.querySelector('[data-mobile-navigation]');
    const mobileViewport = window.matchMedia('(max-width: 820px)');

    if (navigation) {
        const syncNavigation = () => {
            navigation.open = !mobileViewport.matches;
        };

        syncNavigation();
        mobileViewport.addEventListener('change', syncNavigation);

        navigation.querySelectorAll('.site-nav a').forEach((link) => {
            link.addEventListener('click', () => {
                if (mobileViewport.matches) {
                    navigation.open = false;
                }
            });
        });
    }

    const revealItems = document.querySelectorAll('[data-reveal]');

    if (!('IntersectionObserver' in window) || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        return;
    }

    const observer = new IntersectionObserver((entries, currentObserver) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                currentObserver.unobserve(entry.target);
            }
        });
    }, { threshold: 0.12 });

    revealItems.forEach((item) => {
        item.classList.add('will-reveal');
        observer.observe(item);
    });
});
