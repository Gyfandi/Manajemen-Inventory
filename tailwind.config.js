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
            colors: {
                brand: {
                    DEFAULT: '#1E3A5F',
                    hover: '#274B73',
                    active: '#162C49',
                    soft: '#EEF3F8',
                    border: '#C6D4E3',
                },
                accent: {
                    DEFAULT: '#2E6F8E',
                    hover: '#255B75',
                    soft: '#EDF5F9',
                    light: '#5BA4C2',
                },
                canvas: '#F5F7FA',
                surface: '#FFFFFF',
                subtle: '#F1F5F9',
                ink: {
                    DEFAULT: '#172B4D',
                    muted: '#4F5E71',
                    subtle: '#64748B',
                },
                line: {
                    DEFAULT: '#E2E8F0',
                    strong: '#CBD5E1',
                },
            },
            boxShadow: {
                card: '0 1px 2px rgba(23, 43, 77, 0.05)',
                dropdown: '0 4px 12px rgba(23, 43, 77, 0.08), 0 1px 2px rgba(23, 43, 77, 0.04)',
                modal: '0 12px 32px rgba(23, 43, 77, 0.16), 0 2px 6px rgba(23, 43, 77, 0.06)',
            },
        },
    },

    plugins: [forms],
};
