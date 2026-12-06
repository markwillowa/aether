document.addEventListener('DOMContentLoaded', () => {
    initMobileNav();
    initHeroConsoleTabs();
    initThemeFilters();
    initThemePreviewModal();
    initInfoModal();
});

function initMobileNav() {
    const toggleBtn = document.getElementById('mobile-nav-toggle');
    const mobileMenu = document.getElementById('mobile-nav-menu');
    if (!toggleBtn || !mobileMenu) return;

    toggleBtn.addEventListener('click', () => {
        const isOpen = !mobileMenu.classList.contains('hidden');
        mobileMenu.classList.toggle('hidden', isOpen);
        toggleBtn.setAttribute('aria-expanded', String(!isOpen));
    });

    mobileMenu.querySelectorAll('a, button').forEach((el) => {
        el.addEventListener('click', () => {
            mobileMenu.classList.add('hidden');
            toggleBtn.setAttribute('aria-expanded', 'false');
        });
    });
}

function initHeroConsoleTabs() {
    const tabButtons = document.querySelectorAll('[data-console-tab]');
    const tabPanels = document.querySelectorAll('[data-console-panel]');
    if (!tabButtons.length) return;

    tabButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            const target = btn.getAttribute('data-console-tab');
            tabButtons.forEach((b) => {
                const active = b.getAttribute('data-console-tab') === target;
                b.setAttribute('aria-selected', String(active));
                b.classList.toggle('bg-white/10', active);
                b.classList.toggle('text-white', active);
                b.classList.toggle('text-slate-400', !active);
            });
            tabPanels.forEach((panel) => {
                panel.classList.toggle('hidden', panel.getAttribute('data-console-panel') !== target);
            });
        });
    });

    const skinButtons = document.querySelectorAll('[data-preview-skin]');
    const previewTitle = document.getElementById('console-active-theme-name');
    const previewBadge = document.getElementById('console-active-theme-tier');
    const previewBar = document.getElementById('console-active-accent');

    skinButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            const name = btn.getAttribute('data-skin-name');
            const tier = btn.getAttribute('data-skin-tier');
            const accent = btn.getAttribute('data-skin-accent');

            skinButtons.forEach((b) => {
                b.classList.remove('border-blue-500/60', 'bg-blue-500/10', 'text-white');
                b.classList.add('border-white/10', 'bg-white/[0.02]', 'text-slate-300');
            });
            btn.classList.add('border-blue-500/60', 'bg-blue-500/10', 'text-white');
            btn.classList.remove('border-white/10', 'bg-white/[0.02]', 'text-slate-300');

            if (previewTitle) previewTitle.textContent = name;
            if (previewBadge) previewBadge.textContent = tier;
            if (previewBar && accent) {
                previewBar.style.background = accent;
            }
        });
    });
}

function initThemeFilters() {
    const filterButtons = document.querySelectorAll('[data-theme-filter]');
    const themeCards = document.querySelectorAll('[data-theme-card]');
    if (!filterButtons.length || !themeCards.length) return;

    filterButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            const filter = btn.getAttribute('data-theme-filter');

            filterButtons.forEach((b) => {
                const active = b.getAttribute('data-theme-filter') === filter;
                b.classList.toggle('bg-white/10', active);
                b.classList.toggle('text-white', active);
                b.classList.toggle('border-white/20', active);
                b.classList.toggle('text-slate-400', !active);
                b.classList.toggle('border-transparent', !active);
            });

            themeCards.forEach((card) => {
                const tier = card.getAttribute('data-theme-tier');
                const visible = filter === 'all' || tier === filter;
                card.classList.toggle('hidden', !visible);
            });
        });
    });
}

function initThemePreviewModal() {
    const modal = document.getElementById('theme-preview-modal');
    if (!modal) return;

    const imageEl = document.getElementById('modal-theme-image');
    const titleEl = document.getElementById('modal-theme-title');
    const tierEl = document.getElementById('modal-theme-tier');
    const categoryEl = document.getElementById('modal-theme-category');
    const priceEl = document.getElementById('modal-theme-price');
    const versionEl = document.getElementById('modal-theme-version');
    const supportEl = document.getElementById('modal-theme-support');
    const descEl = document.getElementById('modal-theme-description');
    const highlightsEl = document.getElementById('modal-theme-highlights');
    const actionBtn = document.getElementById('modal-theme-action');
    const noticeEl = document.getElementById('modal-theme-notice');

    const closeModal = () => {
        modal.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
        if (noticeEl) noticeEl.classList.add('hidden');
    };

    const openThemeModal = (data, triggerAction = false) => {
        if (imageEl) {
            imageEl.src = data.image;
            imageEl.alt = `${data.name} theme preview`;
        }
        if (titleEl) titleEl.textContent = data.name;
        if (categoryEl) categoryEl.textContent = data.category;
        if (priceEl) priceEl.textContent = data.price;
        if (versionEl) versionEl.textContent = data.version;
        if (supportEl) supportEl.textContent = data.support;
        if (descEl) descEl.textContent = data.description;

        if (tierEl) {
            tierEl.textContent = data.tierLabel;
            tierEl.className = data.tier === 'premium'
                ? 'inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium bg-amber-500/15 text-amber-300 border border-amber-400/30'
                : 'inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium bg-emerald-500/15 text-emerald-300 border border-emerald-400/30';
        }

        if (highlightsEl) {
            highlightsEl.innerHTML = '';
            (data.highlights || []).forEach((item) => {
                const li = document.createElement('li');
                li.className = 'flex items-start gap-2.5 text-sm text-slate-300';
                li.innerHTML = '<span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-blue-400"></span><span></span>';
                li.querySelector('span:last-child').textContent = item;
                highlightsEl.appendChild(li);
            });
        }

        if (actionBtn) {
            actionBtn.textContent = data.tier === 'premium'
                ? `Purchase Theme (${data.price})`
                : 'Download Free Theme';
            actionBtn.dataset.tier = data.tier;
            actionBtn.dataset.name = data.name;
        }

        if (noticeEl) {
            if (triggerAction) {
                showActionNotice(noticeEl, data.tier, data.name);
            } else {
                noticeEl.classList.add('hidden');
            }
        }

        modal.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
    };

    document.querySelectorAll('[data-open-theme]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const payload = JSON.parse(btn.getAttribute('data-open-theme'));
            const isAction = btn.hasAttribute('data-theme-action-trigger');
            openThemeModal(payload, isAction);
        });
    });

    if (actionBtn && noticeEl) {
        actionBtn.addEventListener('click', () => {
            showActionNotice(noticeEl, actionBtn.dataset.tier, actionBtn.dataset.name);
        });
    }

    modal.querySelectorAll('[data-close-modal]').forEach((el) => {
        el.addEventListener('click', closeModal);
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
            closeModal();
        }
    });
}

function showActionNotice(noticeEl, tier, name) {
    noticeEl.textContent = tier === 'premium'
        ? `${name} will be available for checkout & license key delivery once the Theme Marketplace and Payment Gateway phases are enabled.`
        : `${name} package download and AetherCP installation guide will be unlocked in the Theme Marketplace phase.`;
    noticeEl.classList.remove('hidden');
}

function initInfoModal() {
    const modal = document.getElementById('info-modal');
    if (!modal) return;

    const titleEl = document.getElementById('info-modal-title');
    const badgeEl = document.getElementById('info-modal-badge');
    const bodyEl = document.getElementById('info-modal-body');

    const closeModal = () => {
        modal.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    };

    document.querySelectorAll('[data-info-modal]').forEach((btn) => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            const title = btn.getAttribute('data-info-title') || 'Information';
            const badge = btn.getAttribute('data-info-badge') || 'Aether';
            const body = btn.getAttribute('data-info-body') || '';

            if (titleEl) titleEl.textContent = title;
            if (badgeEl) badgeEl.textContent = badge;
            if (bodyEl) bodyEl.textContent = body;

            modal.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
        });
    });

    modal.querySelectorAll('[data-close-info-modal]').forEach((el) => {
        el.addEventListener('click', closeModal);
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
            closeModal();
        }
    });
}
