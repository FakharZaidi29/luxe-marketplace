const defaultTheme = require('tailwindcss/defaultTheme');

/** @type {import('tailwindcss').Config} */
module.exports = {
    darkMode: 'class',
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
                serif: ['"Cormorant Garamond"', ...defaultTheme.fontFamily.serif],
            },
            colors: {
                gold: {
                    50: '#fbf8f0',
                    100: '#f3ead0',
                    200: '#e8d9a8',
                    300: '#dbc27a',
                    400: '#cdac55',
                    500: '#b8923d',
                    600: '#9c7730',
                    700: '#7d5e26',
                    800: '#5f4720',
                    900: '#473518',
                },
            },
        },
    },

    plugins: [require('@tailwindcss/forms')],
};
