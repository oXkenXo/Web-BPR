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
                primary: {
                    DEFAULT: '#003366', // Premium Corporate Blue
                    50: '#e5ebf0',
                    100: '#ccd6e1',
                    200: '#99adc3',
                    300: '#6685a5',
                    400: '#335c86',
                    500: '#003366',
                    600: '#002952',
                    700: '#001f3d',
                    800: '#001429',
                    900: '#000a14',
                },
                secondary: {
                    DEFAULT: '#FFCC00', // Gold / Yellow
                    50: '#fff9e5',
                    100: '#fff4cc',
                    200: '#ffe999',
                    300: '#ffdf66',
                    400: '#ffd433',
                    500: '#ffcc00',
                    600: '#cca300',
                    700: '#997a00',
                    800: '#665200',
                    900: '#332900',
                }
            }
        },
    },
    plugins: [forms],
};
