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
                display: ['"Bricolage Grotesque"', '"Plus Jakarta Sans"', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                // Navy tinta pada kertas dingin; kuning sebagai warna label harga thrift
                ink: { DEFAULT: '#17213A', soft: '#5B6781', faint: '#8892A6' },
                paper: '#F3F5F8',
                line: '#E1E5EC',
                tag: { DEFAULT: '#F6C945', deep: '#8F6A00', wash: '#FFF5D1' },
                denim: { DEFAULT: '#2B4C7E', wash: '#E7EEF8' },
                ok: { DEFAULT: '#1F7556', wash: '#E2F3EB' },
                wait: { DEFAULT: '#8A5A00', wash: '#FFF0CC' },
                bad: { DEFAULT: '#B3392F', wash: '#FBE8E5' },
            },
            boxShadow: {
                lift: '0 10px 30px -12px rgba(23, 33, 58, .28)',
            },
        },
    },

    plugins: [forms],
};
