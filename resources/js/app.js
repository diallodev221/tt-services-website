import './bootstrap';

const root = document.documentElement;

const applyTheme = (theme) => {
    if (theme === 'dark') {
        root.classList.add('dark');
    } else {
        root.classList.remove('dark');
    }
    localStorage.setItem('electronix-shop:theme', theme);
};

const initThemeToggle = () => {
    const toggle = document.querySelector('[data-theme-toggle]');
    if (!toggle) return;

    const icon = toggle.querySelector('[data-theme-toggle-icon]');
    const storedTheme = localStorage.getItem('electronix-shop:theme');
    const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
    const initialTheme = storedTheme ?? (prefersDark ? 'dark' : 'light');

    applyTheme(initialTheme);
    if (icon) {
        icon.textContent = initialTheme === 'dark' ? '☀️' : '🌙';
    }

    toggle.addEventListener('click', () => {
        const theme = root.classList.contains('dark') ? 'light' : 'dark';
        applyTheme(theme);
        if (icon) {
            icon.textContent = theme === 'dark' ? '☀️' : '🌙';
        }
    });
};

const initFloatingWhatsApp = () => {
    const button = document.querySelector('[data-floating-whatsapp]');
    if (!button || !window.appConfig?.whatsappNumber) return;
    const url = `https://wa.me/${window.appConfig.whatsappNumber}?text=Je%20souhaite%20en%20savoir%20plus%20sur%20vos%20offres%20e-commerce`;
    button.addEventListener('click', () => {
        window.open(url, '_blank');
    });
};

const initQuickView = () => {
    const modal = document.getElementById('quick-view-modal');
    if (!modal) return;

    const closeButton = modal.querySelector('[data-quick-view-close]');
    const title = modal.querySelector('[data-quick-view-title]');
    const description = modal.querySelector('[data-quick-view-description]');
    const image = modal.querySelector('[data-quick-view-image]');
    const price = modal.querySelector('[data-quick-view-price]');
    const category = modal.querySelector('[data-quick-view-category]');
    const link = modal.querySelector('[data-quick-view-link]');
    const whatsapp = modal.querySelector('[data-quick-view-whatsapp]');

    const openModal = (product) => {
        if (title) title.textContent = product.title ?? '';
        if (description) description.textContent = product.description ?? '';
        if (price) price.textContent = product.price ?? '';
        if (category) category.textContent = product.category ?? '';
        if (image) image.src = product.image ?? '';
        if (link) link.href = product.link ?? '#';
        if (whatsapp) {
            whatsapp.href = `https://wa.me/${window.appConfig?.whatsappNumber ?? ''}?text=Je%20souhaite%20plus%20d'informations%20sur%20${encodeURIComponent(product.title ?? '')}`;
        }

        modal.classList.remove('pointer-events-none');
        modal.classList.add('pointer-events-auto', 'opacity-100');
    };

    const closeModal = () => {
        modal.classList.add('pointer-events-none');
        modal.classList.remove('pointer-events-auto', 'opacity-100');
    };

    document.addEventListener('click', (event) => {
        const trigger = event.target.closest('[data-quick-view-trigger]');
        if (trigger) {
            const product = {
                title: trigger.getAttribute('data-product-title'),
                description: trigger.getAttribute('data-product-description'),
                price: trigger.getAttribute('data-product-price'),
                category: trigger.getAttribute('data-product-category'),
                image: trigger.getAttribute('data-product-image'),
                link: trigger.getAttribute('data-product-link'),
            };
            openModal(product);
        }

        if (event.target === modal) {
            closeModal();
        }
    });

    if (closeButton) {
        closeButton.addEventListener('click', closeModal);
    }
};

const initViewToggle = () => {
    const grid = document.querySelector('[data-product-grid]');
    if (!grid) return;

    const buttons = document.querySelectorAll('[data-view-toggle]');
    buttons.forEach((button) => {
        button.addEventListener('click', () => {
            const mode = button.getAttribute('data-view-toggle');
            buttons.forEach((btn) => btn.classList.remove('bg-blue-600', 'text-white'));
            button.classList.add('bg-blue-600', 'text-white');

            grid.classList.remove('grid-view', 'list-view');
            grid.classList.add(`${mode}-view`);
        });
    });
};

const initCountdown = () => {
    const target = document.querySelector('[data-countdown-target]');
    if (!target || !window.countdownConfig?.target) return;

    const endTime = new Date(window.countdownConfig.target).getTime();

    const update = () => {
        const now = Date.now();
        const distance = endTime - now;

        if (distance <= 0) {
            target.textContent = 'Offre terminée';
            return;
        }

        const days = Math.floor(distance / (1000 * 60 * 60 * 24));
        const hours = Math.floor((distance / (1000 * 60 * 60)) % 24);
        const minutes = Math.floor((distance / (1000 * 60)) % 60);
        const seconds = Math.floor((distance / 1000) % 60);

        target.textContent = `${days}j ${hours}h ${minutes}m ${seconds}s`;
    };

    update();
    setInterval(update, 1000);
};

window.notify = (message, type = 'success', timeout = 5000) => {
    window.dispatchEvent(
        new CustomEvent('notify', {
            detail: {
                id: Date.now(),
                message,
                type,
                timeout,
            },
        }),
    );
};

document.addEventListener('DOMContentLoaded', () => {
    initThemeToggle();
    initFloatingWhatsApp();
    initQuickView();
    initViewToggle();
    initCountdown();
});
