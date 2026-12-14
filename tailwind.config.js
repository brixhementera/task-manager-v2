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
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            screens: {
                coarse: { raw: '(pointer: coarse)' },
            },
            colors: {
                signalIndigo: '#4f46e5',
                signalIndigoDeep: '#4338ca',
                signalIndigoInk: '#3730a3',
                signalIndigoSoft: '#eef2ff',
                signalIndigoSoftStrong: '#e0e7ff',
                paper: '#ffffff',
                canvas: '#f8fafc',
                hairline: '#e2e8f0',
                ink: '#0f172a',
                inkStrong: '#475569',
                inkMuted: '#64748b',
                inkSoft: '#94a3b8',
                success: '#059669',
                successSoft: '#ecfdf5',
                info: '#2563eb',
                infoSoft: '#eff6ff',
                warning: '#d97706',
                warningSoft: '#fffbeb',
                danger: '#dc2626',
                graphite: '#1f2937',
            },
        },
    },

    plugins: [forms],
};
