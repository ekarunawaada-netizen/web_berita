import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';
import typography from '@tailwindcss/typography';

/** @type {import('tailwindcss').Config} */
export default {
    darkMode: 'class',
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
        './app/Livewire/**/*.php',
        './app/Filament/**/*.php',
    ],
    theme: {
        extend: {
            colors: {
                // Primary palette
                brand: {
                    50:  '#eff6ff',
                    100: '#dbeafe',
                    200: '#bfdbfe',
                    300: '#93c5fd',
                    400: '#60a5fa',
                    500: '#3b82f6',
                    600: '#2563eb',
                    700: '#1d4ed8',
                    800: '#1e40af',
                    900: '#1e3a8a',
                    950: '#172554',
                },
                // Dark theme surfaces
                surface: {
                    DEFAULT: '#080d1a',
                    50:  '#f0f4ff',
                    100: '#0d1425',
                    200: '#111827',
                    300: '#1a2340',
                    400: '#1f2d4a',
                    500: '#243354',
                },
                // AI purple accent
                ai: {
                    DEFAULT: '#8b5cf6',
                    light: '#a78bfa',
                    dark:  '#6d28d9',
                },
                // Live red
                live: {
                    DEFAULT: '#ef4444',
                    dark:   '#dc2626',
                },
            },
            fontFamily: {
                sans:  ['Inter', ...defaultTheme.fontFamily.sans],
                serif: ['Playfair Display', ...defaultTheme.fontFamily.serif],
                mono:  ['JetBrains Mono', ...defaultTheme.fontFamily.mono],
            },
            fontSize: {
                '2xs': ['10px', { lineHeight: '14px' }],
            },
            backgroundImage: {
                'gradient-radial': 'radial-gradient(var(--tw-gradient-stops))',
                'gradient-brand': 'linear-gradient(135deg, #3b82f6, #8b5cf6)',
                'gradient-dark': 'linear-gradient(135deg, #080d1a, #1a2340)',
            },
            boxShadow: {
                'glow-blue':   '0 0 20px rgba(59, 130, 246, 0.35)',
                'glow-purple': '0 0 20px rgba(139, 92, 246, 0.35)',
                'glow-red':    '0 0 20px rgba(239, 68, 68, 0.35)',
                'card':        '0 8px 32px rgba(0, 0, 0, 0.4)',
                'card-hover':  '0 16px 48px rgba(0, 0, 0, 0.5)',
            },
            animation: {
                'fade-in':   'fadeIn 0.5s ease-in-out',
                'fade-up':   'fadeUp 0.6s ease-out',
                'slide-in':  'slideIn 0.4s ease-out',
                'pulse-slow':'pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                'ticker':    'ticker 35s linear infinite',
                'float':     'float 3s ease-in-out infinite',
            },
            keyframes: {
                fadeIn:  { '0%': { opacity: '0' }, '100%': { opacity: '1' } },
                fadeUp:  { '0%': { opacity: '0', transform: 'translateY(24px)' }, '100%': { opacity: '1', transform: 'translateY(0)' } },
                slideIn: { '0%': { opacity: '0', transform: 'translateX(-24px)' }, '100%': { opacity: '1', transform: 'translateX(0)' } },
                ticker:  { '0%': { transform: 'translateX(100%)' }, '100%': { transform: 'translateX(-100%)' } },
                float:   { '0%, 100%': { transform: 'translateY(0)' }, '50%': { transform: 'translateY(-6px)' } },
            },
            typography: (theme) => ({
                DEFAULT: {
                    css: {
                        '--tw-prose-body': theme('colors.slate[700]'),
                        '--tw-prose-headings': theme('colors.slate[900]'),
                        lineHeight: '1.85',
                    },
                },
                invert: {
                    css: {
                        '--tw-prose-body': 'rgba(240, 244, 255, 0.7)',
                        '--tw-prose-headings': theme('colors.slate[100]'),
                        '--tw-prose-links': theme('colors.blue[400]'),
                        '--tw-prose-bold': theme('colors.slate[100]'),
                        '--tw-prose-quotes': theme('colors.slate[200]'),
                        '--tw-prose-quote-borders': theme('colors.blue[500]'),
                        '--tw-prose-code': theme('colors.blue[300]'),
                    },
                },
            }),
        },
    },
    plugins: [forms, typography],
};
