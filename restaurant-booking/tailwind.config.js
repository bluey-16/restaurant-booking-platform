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
                serif: ['Playfair Display', ...defaultTheme.fontFamily.serif],
                amharic: ['"Noto Sans Ethiopic"', 'serif'],
            },
            colors: {
                antiquewhite: {
                    default: '#FAEBD7'
                },
                ethio: {
                    green: '#009A44',
                    yellow: '#FCD116',
                    red: '#CE1126',
                    maroon: '#4A0E17',
                    gold: '#D4AF37',
                    dark: '#1A1A1A',
                }
            }
        },
    },

    plugins: [forms],
};
