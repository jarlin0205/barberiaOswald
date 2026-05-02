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
                gold: {
                    DEFAULT: '#C9A84C',
                    light: '#E8C97A',
                    dark: '#8B6914',
                    shine: '#F5DFA0',
                },
                stone: {
                    ...defaultTheme.colors.stone,
                    950: '#0A0A0A',
                }
            }
        },
    },

    plugins: [forms],
};
