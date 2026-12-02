import './bootstrap';
import Alpine from 'alpinejs';

window.Alpine = Alpine;
Alpine.start();

/* ============================================================
   1. Native <dialog closedby="any"> Fallback & Helpers
   ============================================================ */
document.addEventListener('DOMContentLoaded', () => {
    // Declarative open buttons for browsers without native commandfor
    document.querySelectorAll('[data-open-dialog]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const dlg = document.getElementById(btn.dataset.openDialog);
            if (dlg && typeof dlg.showModal === 'function') {
                dlg.showModal();
            }
        });
    });

    // Pointer-position light-dismiss fallback when closedBy is unsupported
    if (!('closedBy' in HTMLDialogElement.prototype)) {
        const outside = (e, dialog) => {
            const r = dialog.getBoundingClientRect();
            return e.clientX < r.left || e.clientX > r.right || e.clientY < r.top || e.clientY > r.bottom;
        };
        for (const dialog of document.querySelectorAll('dialog[closedby="any"]')) {
            let pressedOutside = false;
            dialog.addEventListener('pointerdown', (e) => {
                pressedOutside = outside(e, dialog);
            });
            dialog.addEventListener('pointerup', (e) => {
                if (pressedOutside && outside(e, dialog)) dialog.close();
            });
        }
    }

    document.querySelectorAll('dialog').forEach((dlg) => {
        dlg.addEventListener('close', () => {
            dlg.returnValue = '';
        });
    });

    /* ============================================================
       2. Swipeable Mobile Navigation Drawer (scroll-snap + IO)
       ============================================================ */
    const drawer = document.getElementById('ps-mobile-drawer');
    const openBtn = document.getElementById('ps-drawer-open');
    if (drawer && openBtn) {
        const scroller = drawer.querySelector('.Drawer-scroller');
        const sheet = drawer.querySelector('.Drawer-sheet');
        const closeBtn = document.getElementById('ps-drawer-close');

        async function openDrawer() {
            drawer.showModal();
            if (!CSS.supports('scroll-initial-target', 'nearest')) {
                scroller.scrollTo({ left: scroller.offsetWidth, behavior: 'instant' });
                await new Promise((r) => requestAnimationFrame(() => requestAnimationFrame(r)));
            }
            scroller.scrollTo({ left: 0, behavior: 'auto' });
        }

        function closeDrawer() {
            scroller.scrollTo({ left: scroller.offsetWidth, behavior: 'auto' });
        }

        const visibleThreshold = 1 / Math.max(window.innerWidth, 320);
        const observer = new IntersectionObserver(
            (entries) => {
                const entry = entries.at(-1);
                if (!entry) return;
                if (entry.intersectionRatio < visibleThreshold && drawer.open) {
                    drawer.close();
                    openBtn.setAttribute('aria-expanded', 'false');
                }
                if (entry.intersectionRatio === 1) {
                    openBtn.setAttribute('aria-expanded', 'true');
                }
            },
            { root: drawer, threshold: [visibleThreshold, 1] }
        );
        observer.observe(sheet);

        if (!CSS.supports('animation-timeline: scroll()')) {
            scroller.addEventListener('scroll', () => {
                const ratio = Math.max(0, Math.min(1, 1 - scroller.scrollLeft / Math.max(sheet.offsetWidth, 1)));
                drawer.style.setProperty('--drawer-backdrop', String(ratio));
            });
        }

        openBtn.addEventListener('click', openDrawer);
        if (closeBtn) closeBtn.addEventListener('click', closeDrawer);
        drawer.addEventListener('click', (event) => {
            if (!sheet.contains(event.target)) closeDrawer();
        });
        drawer.addEventListener('cancel', (event) => {
            if (event.cancelable) {
                event.preventDefault();
                closeDrawer();
            }
        });
    }

    /* ============================================================
       3. Validate Input After Interaction + ARIA Sync
       ============================================================ */
    const linkError = (el, shown) => {
        const errorId = el.dataset.error;
        if (!errorId) return;
        const ids = (el.getAttribute('aria-describedby') || '').split(/\s+/).filter((id) => id && id !== errorId);
        if (shown) ids.push(errorId);
        if (ids.length) el.setAttribute('aria-describedby', ids.join(' '));
        else el.removeAttribute('aria-describedby');
    };

    const announcer = document.createElement('div');
    announcer.setAttribute('aria-live', 'polite');
    announcer.classList.add('visually-hidden');
    document.body.append(announcer);
    let announceTimer;
    let announcedField;

    const spokenText = (node) => {
        const copy = node.cloneNode(true);
        copy.querySelectorAll('[aria-hidden="true"]').forEach((n) => n.remove());
        copy.querySelectorAll('[role="img"][aria-label]').forEach((n) => n.replaceWith(`${n.getAttribute('aria-label')}: `));
        return copy.textContent.replace(/\s+/g, ' ').trim();
    };

    const announceError = (el) => {
        const error = document.getElementById(el.dataset.error);
        if (!error) return;
        const label = el.labels?.[0] ? `${spokenText(el.labels[0])}: ` : '';
        clearTimeout(announceTimer);
        announcer.textContent = '';
        announcedField = el;
        announceTimer = setTimeout(() => {
            announcer.textContent = label + spokenText(error);
        }, 450);
    };

    const flagged = new WeakSet();
    const announced = new WeakSet();
    const supportsUserInvalid = CSS.supports('selector(:user-invalid)');

    const syncAria = (el, announce = false) => {
        if (!el.matches?.('input, select, textarea')) return;
        const invalid = supportsUserInvalid ? el.matches(':user-invalid') : el.classList.contains('user-invalid-fallback');
        if (invalid) {
            if (announce && !announced.has(el)) {
                announceError(el);
                announced.add(el);
            }
            el.setAttribute('aria-invalid', 'true');
            linkError(el, true);
            flagged.add(el);
        } else if (flagged.has(el) || el.getAttribute('aria-invalid') !== 'true') {
            el.setAttribute('aria-invalid', 'false');
            linkError(el, false);
            flagged.delete(el);
            announced.delete(el);
            if (announcedField === el) {
                clearTimeout(announceTimer);
                announcer.textContent = '';
            }
        }
    };

    document.querySelectorAll('input, select, textarea').forEach((el) => syncAria(el));
    document.addEventListener('blur', (e) => {
        if (!supportsUserInvalid && e.target.checkValidity) {
            e.target.classList.toggle('user-invalid-fallback', !e.target.validity.valid);
        }
        syncAria(e.target, true);
    }, true);
    document.addEventListener('input', (e) => {
        if (!supportsUserInvalid && e.target.classList?.contains('user-invalid-fallback') && e.target.checkValidity) {
            e.target.classList.toggle('user-invalid-fallback', !e.target.validity.valid);
        }
        if (e.target.hasAttribute?.('aria-invalid')) syncAria(e.target);
    });
    document.addEventListener('change', (e) => syncAria(e.target, true), true);
    document.addEventListener('invalid', (e) => {
        if (!supportsUserInvalid) e.target.classList.add('user-invalid-fallback');
        announced.add(e.target);
        syncAria(e.target);
    }, true);
    document.addEventListener('reset', (e) => {
        setTimeout(() => [...(e.target.elements || [])].forEach((el) => {
            el.classList?.remove('user-invalid-fallback');
            syncAria(el);
        }));
    }, true);
});

/* ============================================================
   4. Prime Scholar Offline Mode & Auto-Sync Engine
   ============================================================ */
window.PrimeOffline = {
    QUEUE_KEY: 'prime_scholar_offline_queue_v1',
    SIM_KEY: 'prime_scholar_simulated_offline',

    isOffline() {
        return !navigator.onLine || localStorage.getItem(this.SIM_KEY) === '1';
    },

    toggleSimulatedOffline() {
        const next = localStorage.getItem(this.SIM_KEY) === '1' ? '0' : '1';
        localStorage.setItem(this.SIM_KEY, next);
        this.renderStatus();
        if (next === '0') {
            this.syncNow();
        }
    },

    getQueue() {
        try {
            return JSON.parse(localStorage.getItem(this.QUEUE_KEY) || '[]');
        } catch {
            return [];
        }
    },

    enqueue(item) {
        const q = this.getQueue();
        q.push({ ...item, queued_at: new Date().toISOString() });
        localStorage.setItem(this.QUEUE_KEY, JSON.stringify(q));
        this.renderStatus();
        return q.length;
    },

    async syncNow() {
        if (this.isOffline()) return { synced: 0 };
        const queue = this.getQueue();
        if (!queue.length) {
            this.renderStatus();
            return { synced: 0 };
        }
        const csrf = document.querySelector('meta[name="csrf-token"]')?.content;
        try {
            const res = await fetch('/offline-sync', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrf || '',
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ items: queue }),
            });
            if (res.ok) {
                const data = await res.json();
                localStorage.setItem(this.QUEUE_KEY, '[]');
                this.renderStatus();
                window.dispatchEvent(new CustomEvent('ps-offline-synced', { detail: data }));
                return data;
            }
        } catch (err) {
            console.warn('Offline sync deferred:', err);
        }
        return { synced: 0 };
    },

    renderStatus() {
        const offline = this.isOffline();
        const count = this.getQueue().length;
        document.querySelectorAll('[data-offline-pill]').forEach((el) => {
            el.dataset.state = offline ? 'offline' : 'online';
            const label = el.querySelector('[data-offline-label]');
            const dot = el.querySelector('[data-offline-dot]');
            if (label) {
                label.textContent = offline
                    ? `Oflayn rejim (${count} navbatda)`
                    : count > 0
                        ? `Sinxronlanmoqda (${count})`
                        : 'Onlayn · Sinxron';
            }
            if (dot) {
                dot.className = offline
                    ? 'w-2 h-2 rounded-full bg-amber-500 animate-pulse'
                    : 'w-2 h-2 rounded-full bg-emerald-500';
            }
        });
    },
};

window.addEventListener('online', () => {
    window.PrimeOffline.renderStatus();
    window.PrimeOffline.syncNow();
});
window.addEventListener('offline', () => window.PrimeOffline.renderStatus());
document.addEventListener('DOMContentLoaded', () => {
    window.PrimeOffline.renderStatus();
    if (!window.PrimeOffline.isOffline() && window.PrimeOffline.getQueue().length > 0) {
        window.PrimeOffline.syncNow();
    }

    /* ============================================================
       5. PWA Service Worker + Web Install API (install-web-app)
       ============================================================ */
    if ('serviceWorker' in navigator) {
        window.addEventListener('load', () => {
            navigator.serviceWorker.register('/sw.js').catch((err) => {
                console.warn('ServiceWorker registration skipped:', err);
            });
        });
    }

    const installButtons = [...document.querySelectorAll('[data-install-app]')];
    const installStatuses = [...document.querySelectorAll('[data-install-status]')];
    if (installButtons.length) {
        const supportsWebInstall = typeof Navigator.prototype.install === 'function';
        let deferredInstallPrompt;

        const setStatus = (msg) => installStatuses.forEach((el) => { el.textContent = msg; });
        const setHidden = (isHidden) => installButtons.forEach((btn) => { btn.hidden = isHidden; });

        if (supportsWebInstall) {
            setHidden(false);
        }

        window.addEventListener('beforeinstallprompt', (event) => {
            event.preventDefault();
            deferredInstallPrompt = event;
            if (!supportsWebInstall) {
                setHidden(false);
            }
        });

        installButtons.forEach((btn) => {
            btn.addEventListener('click', async () => {
                if (btn.getAttribute('aria-disabled') === 'true') return;
                btn.setAttribute('aria-disabled', 'true');

                try {
                    if (supportsWebInstall) {
                        await navigator.install();
                        setStatus('Ilova muvaffaqiyatli o\'rnatildi yoki ochildi.');
                        setHidden(true);
                    } else if (deferredInstallPrompt) {
                        const promptEvent = deferredInstallPrompt;
                        deferredInstallPrompt = undefined;
                        await promptEvent.prompt();
                        const { outcome } = await promptEvent.userChoice;
                        setStatus(outcome === 'accepted' ? 'Ilova muvaffaqiyatli o\'rnatildi.' : 'O\'rnatish bekor qilindi.');
                        if (!deferredInstallPrompt) {
                            setHidden(true);
                        }
                    }
                } catch (error) {
                    if (error?.name === 'AbortError') {
                        setStatus('O\'rnatish bekor qilindi.');
                    } else {
                        setStatus('Ilovani o\'rnatishni boshlab bo\'lmadi.');
                        console.error(error);
                    }
                } finally {
                    btn.removeAttribute('aria-disabled');
                }
            });
        });
    }
});
