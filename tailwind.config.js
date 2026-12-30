import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                // Skema utama: Biru
                primary: {
                    50:  '#eff6ff',
                    100: '#dbeafe',
                    200: '#bfdbfe',
                    300: '#93c5fd',
                    400: '#60a5fa',
                    500: '#3b82f6',   // blue-500 — warna aksen utama
                    600: '#2563eb',   // blue-600 — tombol utama
                    700: '#1d4ed8',   // blue-700 — hover tombol
                    800: '#1e40af',
                    900: '#1e3a8a',
                    950: '#172554',
                },
                // Sidebar: slate gelap solid
                sidebar: {
                    bg:     '#0f172a',   // slate-900
                    hover:  '#1e293b',   // slate-800
                    active: '#1e3a5f',   // biru gelap untuk item aktif
                    text:   '#cbd5e1',   // slate-300
                    muted:  '#64748b',   // slate-500
                },
            },
            borderRadius: {
                'xl':  '0.75rem',
                '2xl': '1rem',
                '3xl': '1.5rem',
            },
            boxShadow: {
                'soft':    '0 2px 15px -3px rgba(0,0,0,.07), 0 10px 20px -2px rgba(0,0,0,.04)',
                'card':    '0 1px 3px 0 rgba(0,0,0,.08), 0 1px 2px -1px rgba(0,0,0,.06)',
                'card-hover': '0 4px 12px -2px rgba(0,0,0,.10), 0 2px 6px -1px rgba(0,0,0,.06)',
                'sidebar': '4px 0 24px rgba(0,0,0,.20)',
            },
            transitionDuration: {
                '150': '150ms',
                '200': '200ms',
            },
        },
    },

    plugins: [forms],
};
