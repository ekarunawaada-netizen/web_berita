import './bootstrap';
import Alpine from 'alpinejs';
import Collapse from '@alpinejs/collapse';
import Focus from '@alpinejs/focus';
import Persist from '@alpinejs/persist';
import ApexCharts from 'apexcharts';
import { Editor } from '@tiptap/core';
import StarterKit from '@tiptap/starter-kit';
import Image from '@tiptap/extension-image';
import Link from '@tiptap/extension-link';
import CharacterCount from '@tiptap/extension-character-count';
import Placeholder from '@tiptap/extension-placeholder';

// ================================
// ALPINE.JS PLUGINS
// ================================
Alpine.plugin(Collapse);
Alpine.plugin(Focus);
Alpine.plugin(Persist);

// ================================
// ALPINE.JS GLOBAL DATA
// ================================

/**
 * Main app layout store
 */
document.addEventListener('alpine:init', () => {

    // Global app layout (theme, menu, scroll)
    Alpine.data('appLayout', () => ({
        isDark: Alpine.$persist(true).as('dark_mode'),
        menuOpen: false,
        scrolled: false,

        init() {
            this.applyTheme();
        },

        toggleTheme() {
            this.isDark = !this.isDark;
            this.applyTheme();
        },

        applyTheme() {
            if (this.isDark) {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
        }
    }));

    // Counter animation for stats
    Alpine.data('counter', (target) => ({
        value: 0,
        target: target,
        start() {
            const duration = 1500;
            const step = target / (duration / 16);
            const timer = setInterval(() => {
                this.value = Math.min(this.value + step, target);
                if (this.value >= target) clearInterval(timer);
            }, 16);
        },
        formatted() {
            return Math.floor(this.value).toLocaleString('id-ID');
        }
    }));

    // Toast notification system
    Alpine.data('toastSystem', () => ({
        toasts: [],
        show(message, type = 'info', duration = 5000) {
            const id = Date.now();
            this.toasts.push({ id, message, type });
            setTimeout(() => this.remove(id), duration);
        },
        remove(id) {
            this.toasts = this.toasts.filter(t => t.id !== id);
        }
    }));

    // TipTap Editor wrapper
    Alpine.data('articleEditor', (initialContent = '') => ({
        editor: null,
        content: initialContent,
        wordCount: 0,
        charCount: 0,

        init() {
            this.editor = new Editor({
                element: this.$refs.editorElement,
                extensions: [
                    StarterKit,
                    Image.configure({ allowBase64: true }),
                    Link.configure({ openOnClick: false }),
                    CharacterCount,
                    Placeholder.configure({
                        placeholder: 'Mulai menulis artikel Anda di sini...',
                    }),
                ],
                content: this.content,
                onUpdate: ({ editor }) => {
                    this.content   = editor.getHTML();
                    this.wordCount = editor.storage.characterCount.words();
                    this.charCount = editor.storage.characterCount.characters();
                    this.$dispatch('editor-update', { content: this.content });
                },
            });
        },

        destroy() {
            if (this.editor) {
                this.editor.destroy();
            }
        },

        // Toolbar commands
        toggleBold()      { this.editor.chain().focus().toggleBold().run(); },
        toggleItalic()    { this.editor.chain().focus().toggleItalic().run(); },
        toggleH2()        { this.editor.chain().focus().toggleHeading({ level: 2 }).run(); },
        toggleH3()        { this.editor.chain().focus().toggleHeading({ level: 3 }).run(); },
        toggleBulletList(){ this.editor.chain().focus().toggleBulletList().run(); },
        toggleOrderedList(){ this.editor.chain().focus().toggleOrderedList().run(); },
        toggleBlockquote(){ this.editor.chain().focus().toggleBlockquote().run(); },
        setLink() {
            const url = window.prompt('Masukkan URL:');
            if (url) this.editor.chain().focus().setLink({ href: url }).run();
        },
        insertImage() {
            const url = window.prompt('URL Gambar:');
            if (url) this.editor.chain().focus().setImage({ src: url }).run();
        },
        undo() { this.editor.chain().focus().undo().run(); },
        redo() { this.editor.chain().focus().redo().run(); },

        isActive(type, opts = {}) {
            return this.editor?.isActive(type, opts);
        }
    }));

    // ApexCharts dashboard chart
    Alpine.data('dashboardChart', (seriesData) => ({
        chart: null,
        init() {
            this.$nextTick(() => {
                this.chart = new ApexCharts(this.$el, {
                    chart: {
                        type: 'area',
                        height: 260,
                        toolbar: { show: false },
                        background: 'transparent',
                        fontFamily: 'Inter, sans-serif',
                    },
                    colors: ['#3b82f6', '#8b5cf6'],
                    fill: {
                        type: 'gradient',
                        gradient: {
                            shadeIntensity: 1,
                            opacityFrom: 0.3,
                            opacityTo: 0.05,
                        }
                    },
                    stroke: { curve: 'smooth', width: 2 },
                    grid: {
                        borderColor: 'rgba(255,255,255,0.05)',
                        strokeDashArray: 4,
                    },
                    xaxis: {
                        categories: seriesData.labels,
                        labels: { style: { colors: '#64748b', fontSize: '11px' } },
                        axisBorder: { show: false },
                    },
                    yaxis: {
                        labels: { style: { colors: '#64748b', fontSize: '11px' } },
                    },
                    series: seriesData.series,
                    legend: { labels: { colors: '#94a3b8' } },
                    tooltip: {
                        theme: 'dark',
                        x: { show: true },
                    },
                });
                this.chart.render();
            });
        }
    }));
});

// ================================
// GLOBAL UTILITIES
// ================================

/**
 * Show toast notification
 */
window.showToast = function(title, message, type = 'info') {
    const container = document.getElementById('toast-container');
    if (!container) return;

    const icons = { info: '📰', success: '✅', error: '❌', warning: '⚠️', live: '⚡' };
    const types = { info: 'toast-new', success: 'toast-success', error: 'toast-error', warning: 'toast-warning' };

    const toast = document.createElement('div');
    toast.className = `toast ${types[type] || 'toast-new'}`;
    toast.setAttribute('role', 'alert');
    toast.innerHTML = `
        <span class="text-xl flex-shrink-0 mt-0.5">${icons[type] || '📰'}</span>
        <div class="flex-1 min-w-0">
            <div class="text-sm font-bold text-white">${title}</div>
            ${message ? `<div class="text-xs text-slate-400 mt-0.5 leading-relaxed">${message}</div>` : ''}
        </div>
        <button onclick="this.closest('.toast').remove()"
                class="text-slate-600 hover:text-white transition-colors flex-shrink-0 text-lg leading-none"
                aria-label="Tutup">✕</button>
    `;
    container.appendChild(toast);

    setTimeout(() => { if (toast.parentElement) toast.remove(); }, 6000);
};

// ================================
// BACK TO TOP
// ================================
const backToTopBtn = document.getElementById('back-to-top');
if (backToTopBtn) {
    window.addEventListener('scroll', () => {
        const visible = window.scrollY > 600;
        backToTopBtn.classList.toggle('opacity-100', visible);
        backToTopBtn.classList.toggle('opacity-0', !visible);
        backToTopBtn.classList.toggle('pointer-events-auto', visible);
        backToTopBtn.classList.toggle('pointer-events-none', !visible);
    });
    backToTopBtn.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
}

// ================================
// SCROLL ANIMATION (Intersection Observer)
// ================================
const animateObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.style.opacity = '1';
            entry.target.style.transform = 'translateY(0)';
            animateObserver.unobserve(entry.target);
        }
    });
}, { threshold: 0.1 });

document.querySelectorAll('.animate-on-scroll').forEach(el => {
    el.style.opacity = '0';
    el.style.transform = 'translateY(24px)';
    el.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
    animateObserver.observe(el);
});

// ================================
// LIVEWIRE EVENTS (from PHP)
// ================================
document.addEventListener('livewire:initialized', () => {
    // Listen for Livewire dispatch events
    window.Livewire.on('notify', ({ title, message, type }) => {
        window.showToast(title, message, type);
    });
});

// ================================
// SEARCH — Keyboard shortcut (Ctrl+K / Cmd+K)
// ================================
document.addEventListener('keydown', (e) => {
    if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
        e.preventDefault();
        document.getElementById('nav-search')?.focus();
    }
});

// ================================
// MOUNT ALPINE
// ================================
window.Alpine = Alpine;
Alpine.start();
