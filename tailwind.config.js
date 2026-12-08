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
            colors: {
                navy: {
                    DEFAULT: '#17263F',
                    50: '#EEF2F7',
                    100: '#D5DFEC',
                    200: '#AABFD9',
                    300: '#7D9EC4',
                    400: '#4F77A8',
                    500: '#2E507E',
                    600: '#1F395C',
                    700: '#17263F',
                    800: '#101B2E',
                    900: '#09101C',
                },
                beige: {
                    DEFAULT: '#E9E1D2',
                    50: '#FAF8F4',
                    100: '#F4EFE6',
                    200: '#E9E1D2',
                    300: '#D8CBB3',
                    400: '#C4B18F',
                },
                gold: {
                    DEFAULT: '#B99A62',
                    50: '#F8F4EC',
                    100: '#EFE6D3',
                    200: '#DFCCA7',
                    300: '#CEB27D',
                    400: '#B99A62',
                    500: '#9F804A',
                    600: '#7F653A',
                },
                offwhite: '#F7F7F4',
                forest: {
                    DEFAULT: '#263C35',
                    50: '#EDF2F0',
                    100: '#D5E1DD',
                    200: '#ADC4BC',
                    500: '#35544A',
                    600: '#263C35',
                    700: '#1C2D27',
                },
            },
            fontFamily: {
                sans: ['"Plus Jakarta Sans"', 'Inter', ...defaultTheme.fontFamily.sans],
            },
            boxShadow: {
                'soft': '0 2px 12px -2px rgba(23, 38, 63, 0.06), 0 1px 4px -1px rgba(23, 38, 63, 0.04)',
                'card': '0 4px 20px -4px rgba(23, 38, 63, 0.08)',
            },
        },
    },

    plugins: [forms],
};
