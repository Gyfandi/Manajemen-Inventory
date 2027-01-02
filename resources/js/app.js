import Alpine from 'alpinejs';
import './crud';

window.Alpine = Alpine;

document.addEventListener('alpine:init', () => {
    Alpine.store('shell', {
        mobileOpen: false,
        collapsed: (() => {
            try {
                return localStorage.getItem('ig_sidebar_collapsed') === '1';
            } catch {
                return false;
            }
        })(),
        lastTrigger: null,
        toggleCollapse() {
            this.collapsed = !this.collapsed;
            try {
                localStorage.setItem('ig_sidebar_collapsed', this.collapsed ? '1' : '0');
            } catch {
                // Ignore storage errors in restricted contexts
            }
        },
        openMobile(triggerEl = null) {
            this.lastTrigger = triggerEl;
            this.mobileOpen = true;
            document.body.classList.add('overflow-hidden');
        },
        closeMobile() {
            this.mobileOpen = false;
            document.body.classList.remove('overflow-hidden');
            if (this.lastTrigger && typeof this.lastTrigger.focus === 'function') {
                setTimeout(() => this.lastTrigger.focus(), 50);
                this.lastTrigger = null;
            }
        },
    });

    Alpine.store('confirm', {
        open: false,
        action: '',
        method: 'DELETE',
        title: 'Konfirmasi Hapus',
        message: 'Data yang dihapus tidak dapat dikembalikan. Lanjutkan?',
        confirmLabel: 'Ya, Hapus',
        lastTrigger: null,
        show({ action, title, message, confirmLabel, method, trigger }) {
            this.action = action || '';
            this.method = method || 'DELETE';
            this.title = title || 'Konfirmasi Hapus';
            this.message = message || 'Data yang dihapus tidak dapat dikembalikan. Lanjutkan?';
            this.confirmLabel = confirmLabel || 'Ya, Hapus';
            this.lastTrigger = trigger || document.activeElement;
            this.open = true;
            document.body.classList.add('overflow-hidden');
            setTimeout(() => {
                const cancelBtn = document.querySelector('[data-confirm-cancel]');
                if (cancelBtn) cancelBtn.focus();
            }, 50);
        },
        close() {
            this.open = false;
            document.body.classList.remove('overflow-hidden');
            if (this.lastTrigger && typeof this.lastTrigger.focus === 'function') {
                setTimeout(() => this.lastTrigger.focus(), 50);
                this.lastTrigger = null;
            }
        },
    });

    Alpine.data('loadingForm', () => ({
        submitting: false,
        onSubmit(event) {
            if (event.target.checkValidity && !event.target.checkValidity()) {
                return;
            }
            if (this.submitting) {
                event.preventDefault();
                return;
            }
            this.submitting = true;
        },
    }));
});

// Close mobile drawer on Escape
document.addEventListener('keydown', (event) => {
    if (event.key !== 'Escape') return;
    if (window.Alpine?.store('confirm')?.open) {
        window.Alpine.store('confirm').close();
        return;
    }
    if (window.Alpine?.store('shell')?.mobileOpen) {
        window.Alpine.store('shell').closeMobile();
    }
});

// Progressive enhancement for forms carrying data-confirm attribute
document.addEventListener('submit', (event) => {
    const form = event.target;
    if (!(form instanceof HTMLFormElement)) return;

    if (form.dataset.confirm && window.Alpine?.store('confirm')) {
        event.preventDefault();
        window.Alpine.store('confirm').show({
            action: form.getAttribute('action'),
            method: form.querySelector('input[name="_method"]')?.value || 'DELETE',
            title: form.dataset.confirmTitle || 'Konfirmasi Hapus',
            message: form.dataset.confirm,
            confirmLabel: form.dataset.confirmLabel || 'Ya, Hapus',
            trigger: event.submitter || form.querySelector('button[type="submit"], button'),
        });
        return;
    }

    // Prevent double-submit & show loading indicator on non-GET forms marked data-loading
    if (form.dataset.loading !== undefined && form.checkValidity()) {
        const submitter = event.submitter || form.querySelector('button[type="submit"]');
        if (submitter && !submitter.dataset.submitted) {
            submitter.dataset.submitted = '1';
            submitter.disabled = true;
            const spinner = submitter.querySelector('[data-spinner]');
            const label = submitter.querySelector('[data-label]');
            if (spinner) spinner.classList.remove('hidden');
            if (label && submitter.dataset.loadingText) {
                label.textContent = submitter.dataset.loadingText;
            }
            submitter.classList.add('opacity-75');
        }
    }
});

// Reset any stuck loading submit buttons when navigating back via bfcache
window.addEventListener('pageshow', () => {
    document.querySelectorAll('button[data-submitted="1"]').forEach((btn) => {
        btn.disabled = false;
        delete btn.dataset.submitted;
        btn.classList.remove('opacity-75');
        const spinner = btn.querySelector('[data-spinner]');
        if (spinner) spinner.classList.add('hidden');
    });
});

Alpine.start();
