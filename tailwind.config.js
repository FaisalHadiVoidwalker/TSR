import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
        './resources/js/**/*.jsx',
        './src/**/*.js',
        './src/**/*.jsx',
    ],

    theme: {
        extend: {
            colors: {
                brand: {
                    dark: '#1A2421',
                    gold: '#FFB703',
                    cream: '#FFF8E8',
                    muted: '#5F6F68',
                    title: '#D4A017',
                },
            },
            fontFamily: {
                sans: ['Poppins', ...defaultTheme.fontFamily.sans],
            },
            boxShadow: {
                soft: '0 24px 70px rgba(26, 36, 33, 0.12)',
            },
        },
    },

    plugins: [forms],
};
