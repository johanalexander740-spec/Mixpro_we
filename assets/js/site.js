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

    if ('IntersectionObserver' in window && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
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
    }

    document.querySelectorAll('[data-product-interest]').forEach((link) => {
        link.addEventListener('click', () => {
            const product = document.querySelector('[name="product_interest"]');
            if (product) {
                product.value = link.dataset.productInterest;
            }
        });
    });

    document.querySelectorAll('[data-whatsapp-product]').forEach((link) => {
        const product = link.dataset.whatsappProduct;
        const message = `Hola estoy interesado en ${product}.`;
        link.href = `https://wa.me/573108930867?text=${encodeURIComponent(message)}`;
    });

    const quoteForm = document.querySelector('[data-whatsapp-form]');
    const quoteFeedback = document.querySelector('[data-quote-feedback]');

    if (quoteForm) {
        quoteForm.addEventListener('submit', (event) => {
            event.preventDefault();

            if (!quoteForm.reportValidity()) {
                return;
            }

            const values = new FormData(quoteForm);
            const message = [
                'Hola MIXPRO, quiero solicitar una cotización.',
                `Nombre: ${values.get('name')}`,
                values.get('company') ? `Empresa: ${values.get('company')}` : '',
                values.get('product_interest') ? `Producto: ${values.get('product_interest')}` : '',
                values.get('application') ? `¿Qué estoy fabricando?: ${values.get('application')}` : '',
            ].filter(Boolean).join('\n');
            const phone = quoteForm.dataset.whatsappPhone;

            if (!/^\d+$/.test(phone)) {
                if (quoteFeedback) {
                    quoteFeedback.textContent = 'No se pudo preparar WhatsApp. Escríbenos directamente al +57 310 893 0867.';
                }
                return;
            }

            const whatsappUrl = `https://wa.me/${encodeURIComponent(phone)}?text=${encodeURIComponent(message)}`;
            window.open(whatsappUrl, '_blank', 'noopener,noreferrer');

            if (quoteFeedback) {
                const fallbackLink = document.createElement('a');
                fallbackLink.href = whatsappUrl;
                fallbackLink.target = '_blank';
                fallbackLink.rel = 'noopener noreferrer';
                fallbackLink.textContent = 'abre WhatsApp';
                quoteFeedback.replaceChildren(
                    document.createTextNode('Revisa y envía el mensaje en WhatsApp. Si no se abrió la pestaña, '),
                    fallbackLink,
                    document.createTextNode('.')
                );
            }
        });
    }

    const shareButton = document.querySelector('[data-share-page]');
    const shareFeedback = document.querySelector('[data-share-feedback]');

    if (shareButton) {
        shareButton.addEventListener('click', async () => {
            const shareData = {
                title: document.title,
                text: 'MIXPRO — Soluciones químicas y aditivos para construcción.',
                url: window.location.href,
            };

            if (navigator.share) {
                try {
                    await navigator.share(shareData);
                } catch (error) {
                    if (error.name !== 'AbortError' && shareFeedback) {
                        shareFeedback.textContent = 'No se pudo abrir el menú para compartir.';
                    }
                }
                return;
            }

            try {
                await navigator.clipboard.writeText(shareData.url);
                if (shareFeedback) {
                    shareFeedback.textContent = 'Enlace copiado. Ya puedes compartirlo en tus redes.';
                }
            } catch {
                if (shareFeedback) {
                    shareFeedback.textContent = `Copia este enlace para compartirlo: ${shareData.url}`;
                }
            }
        });
    }

    const currentYear = document.querySelector('[data-current-year]');
    if (currentYear) {
        currentYear.textContent = new Date().getFullYear();
    }
});
