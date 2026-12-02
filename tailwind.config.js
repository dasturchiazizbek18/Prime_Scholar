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
                sans: ['"Plus Jakarta Sans"', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                indigoBrand: {
                    DEFAULT: '#3B3FD9',
                    dark: '#2B2FB5',
                    soft: '#E8E9FB',
                    tint: '#C9CBF5',
                },
                ink: {
                    DEFAULT: '#12152F',
                    muted: '#565B7A',
                },
                canvas: '#F5F6FB',
                line: '#E3E5F2',
                emeraldTone: '#0B6B45',
                amberTone: '#A33A00',
            },
            boxShadow: {
                'indigo-card': '0 30px 70px -40px rgba(43, 47, 181, 0.45)',
                'soft-card': '0 10px 30px -18px rgba(18, 21, 47, 0.16)',
            },
        },
    },

    plugins: [forms],
};
