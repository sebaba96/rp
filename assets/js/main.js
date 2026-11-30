initNavigation();
initNavContrast();
initServiceTabs();
initContactEmail();
initScrollFocus();
initCardScrollFlip();

/**
 * On touch screens, flips the service card that sits at the top third of the screen,
 * the same flip a mouse hover gives on a desktop.
 */
function initCardScrollFlip() {
    const cards = [...document.querySelectorAll('.flip-card')];
    const hoverScreen = window.matchMedia('(hover: hover) and (pointer: fine)');

    if (cards.length === 0) {
        return;
    }

    let queued = false;

    /**
     * Flips only the card that crosses the focus line, one third down the screen.
     */
    function update() {
        queued = false;

        if (hoverScreen.matches) {
            cards.forEach((card) => card.classList.remove('is-flipped'));
            return;
        }

        const focusLine = window.innerHeight / 3;
        cards.forEach((card) => {
            const box = card.getBoundingClientRect();
            card.classList.toggle('is-flipped', box.top <= focusLine && box.bottom > focusLine);
        });
    }

    /**
     * Runs the update at most once per frame while scrolling.
     */
    function queue() {
        if (!queued) {
            queued = true;
            requestAnimationFrame(update);
        }
    }

    window.addEventListener('scroll', queue, { passive: true });
    window.addEventListener('resize', queue);
    update();
}

/**
 * Brings page blocks into focus as they enter the viewport.
 */
function initScrollFocus() {
    const nodes = [];

    /**
     * Marks one element so it can fade in on scroll.
     */
    function add(node, delay) {
        if (!(node instanceof HTMLElement) || node.classList.contains('reveal')) {
            return;
        }

        node.classList.add('reveal');
        node.style.setProperty('--reveal-delay', delay);
        nodes.push(node);
    }

    document.querySelectorAll('.facts li, .flip-card, .timeline li').forEach((node) => {
        const siblings = [...node.parentElement.children];
        add(node, `${siblings.indexOf(node) * 90}ms`);
    });

    document.querySelectorAll(
        '.page-intro, .work-head, .clients, .about-copy, .about-close, .contact-form-wrap, .contact-aside, .service-tabs, .footer-brand'
    ).forEach((node) => add(node, '0ms'));

    const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (reduce || !('IntersectionObserver' in window)) {
        nodes.forEach((node) => node.classList.add('is-inview'));
        return;
    }

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) {
                return;
            }

            entry.target.classList.add('is-inview');
            observer.unobserve(entry.target);
        });
    }, { threshold: 0.08, rootMargin: '0px 0px 4% 0px' });

    nodes.forEach((node) => {
        const box = node.getBoundingClientRect();
        const alreadyVisible = box.top < window.innerHeight * 0.92 && box.bottom > 0;

        if (alreadyVisible) {
            node.classList.add('is-inview');
            return;
        }

        observer.observe(node);
    });

    document.documentElement.classList.add('reveal-ready');
}

/**
 * Opens and closes the navigation on small screens.
 */
function initNavigation() {
    const toggle = document.querySelector('.nav-toggle');
    const links = document.querySelector('.nav-links');

    if (!(toggle instanceof HTMLButtonElement) || !links) {
        return;
    }

    toggle.addEventListener('click', () => {
        const open = links.classList.toggle('is-open');
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    });

    links.addEventListener('click', (event) => {
        if (event.target instanceof HTMLAnchorElement) {
            links.classList.remove('is-open');
            toggle.setAttribute('aria-expanded', 'false');
        }
    });
}

/**
 * Switches the home navigation to the paper colour once the hero passes behind it.
 */
function initNavContrast() {
    const nav = document.querySelector('.site-nav');
    const hero = document.querySelector('.hero');

    if (!nav || !hero) {
        return;
    }

    /**
     * Paints the navigation as soon as the hero no longer fills the area behind it.
     */
    function updateNavContrast() {
        const bottom = hero.getBoundingClientRect().bottom;
        nav.classList.toggle('is-solid', bottom < nav.offsetHeight + 12);
    }

    updateNavContrast();
    window.addEventListener('scroll', updateNavContrast, { passive: true });
    window.addEventListener('resize', updateNavContrast);
}

/**
 * Shows one service panel at a time and follows the hash from the home-page cards.
 */
function initServiceTabs() {
    const root = document.querySelector('[data-tabs]');

    if (!root) {
        return;
    }

    const tabs = [...root.querySelectorAll('[role="tab"]')];
    const panels = [...root.querySelectorAll('[role="tabpanel"]')];
    const slugs = tabs.map((tab) => tab.dataset.slug || '');
    let opened = false;

    /**
     * Scrolls the tab strip so the selected tab sits in view, then focuses it.
     */
    function revealTab(tab, immediate) {
        const list = tab.closest('.tablist');

        if (list) {
            const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            const left = tab.offsetLeft - Math.max(0, (list.clientWidth - tab.offsetWidth) / 2);

            list.scrollTo({
                left: Math.max(0, left),
                behavior: immediate || reduce ? 'auto' : 'smooth',
            });
        }

        if (document.activeElement !== tab) {
            tab.focus({ preventScroll: true });
        }
    }

    /**
     * Selects a service tab and optionally writes its slug into the page address.
     */
    function activate(slug, updateHash) {
        let selectedTab = null;

        tabs.forEach((tab) => {
            const selected = tab.dataset.slug === slug;
            tab.setAttribute('aria-selected', selected ? 'true' : 'false');
            tab.tabIndex = selected ? 0 : -1;

            if (selected) {
                selectedTab = tab;
            }
        });

        panels.forEach((panel) => {
            panel.hidden = panel.id !== 'panel-' + slug;
        });

        if (selectedTab) {
            revealTab(selectedTab, !opened);
            opened = true;
        }

        if (updateHash) {
            history.replaceState(null, '', '#' + slug);
        }
    }

    const fromHash = window.location.hash.replace('#', '');
    activate(slugs.includes(fromHash) ? fromHash : slugs[0], false);
    initTabDrag(root.querySelector('.tablist'));

    tabs.forEach((tab) => {
        tab.addEventListener('click', () => activate(tab.dataset.slug || '', true));
    });

    root.addEventListener('keydown', (event) => {
        if (event.key !== 'ArrowRight' && event.key !== 'ArrowLeft') {
            return;
        }

        const current = tabs.findIndex((tab) => tab.getAttribute('aria-selected') === 'true');
        const direction = event.key === 'ArrowRight' ? 1 : -1;
        const next = (current + direction + tabs.length) % tabs.length;
        event.preventDefault();
        tabs[next].focus();
        activate(tabs[next].dataset.slug || '', true);
    });

    window.addEventListener('hashchange', () => {
        const slug = window.location.hash.replace('#', '');
        if (slugs.includes(slug)) {
            activate(slug, false);
        }
    });
}

/**
 * Lets the tab strip be dragged sideways on a narrow screen.
 * A tap still reaches the button; only a real sideways drag is swallowed.
 */
function initTabDrag(list) {
    if (!list) {
        return;
    }

    const narrow = window.matchMedia('(max-width: 760px)');
    let pointerId = null;
    let startX = 0;
    let startScroll = 0;
    let dragged = false;

    list.addEventListener('pointerdown', (event) => {
        if (!narrow.matches || event.pointerType === 'touch' || event.button !== 0) {
            return;
        }

        if (list.scrollWidth <= list.clientWidth) {
            return;
        }

        pointerId = event.pointerId;
        startX = event.clientX;
        startScroll = list.scrollLeft;
        dragged = false;
    });

    window.addEventListener('pointermove', (event) => {
        if (event.pointerId !== pointerId) {
            return;
        }

        const distance = event.clientX - startX;

        if (Math.abs(distance) < 10) {
            return;
        }

        dragged = true;
        list.classList.add('is-dragging');
        list.scrollLeft = startScroll - distance;
    });

    /**
     * Stops tracking the pointer. A drag blocks the click that follows it.
     */
    function finish(event) {
        if (event.pointerId !== pointerId) {
            return;
        }

        pointerId = null;
        list.classList.remove('is-dragging');

        if (!dragged) {
            return;
        }

        const blockClick = (clickEvent) => {
            clickEvent.preventDefault();
            clickEvent.stopPropagation();
            dragged = false;
        };

        list.addEventListener('click', blockClick, { capture: true, once: true });
        window.setTimeout(() => {
            list.removeEventListener('click', blockClick, true);
            dragged = false;
        }, 0);
    }

    window.addEventListener('pointerup', finish);
    window.addEventListener('pointercancel', (event) => {
        if (event.pointerId !== pointerId) {
            return;
        }

        pointerId = null;
        dragged = false;
        list.classList.remove('is-dragging');
    });
}

/**
 * Requires the contact e-mail and checks that it is a real address before sending.
 */
function initContactEmail() {
    const form = document.querySelector('.contact-form');
    const input = document.querySelector('#email');
    const error = document.querySelector('#email-error');

    if (!(form instanceof HTMLFormElement) || !(input instanceof HTMLInputElement) || !error) {
        return;
    }

    /**
     * Shows a message when the address is missing or not shaped like an e-mail.
     */
    function validateEmail() {
        const value = input.value.trim();
        let message = '';

        if (value === '') {
            message = 'Upišite adresu e-pošte.';
        } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(value)) {
            message = 'Upišite ispravnu adresu e-pošte.';
        }

        error.textContent = message;
        error.hidden = message === '';
        input.classList.toggle('is-invalid', message !== '');
        input.setAttribute('aria-invalid', message === '' ? 'false' : 'true');

        return message === '';
    }

    input.addEventListener('input', () => {
        if (input.classList.contains('is-invalid')) {
            validateEmail();
        }
    });

    form.addEventListener('submit', (event) => {
        if (!validateEmail()) {
            event.preventDefault();
            input.focus();
        }
    });
}

