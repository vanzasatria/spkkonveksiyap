import defaultTheme from 'tailwindcss/defaultTheme';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
    ],
    theme: {
        extend: {
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                primary: {
                    50:  '#effafa',
                    100: '#d7f2f2',
                    200: '#b3e5e6',
                    300: '#7fd1d3',
                    400: '#43b5b8',
                    500: '#1a9a9d',
                    600: '#109B9D',
                    700: '#0D8B8D',
                    800: '#09696B',
                    900: '#064e50',
                    950: '#033032',
                },
            },
            sidebar: {
                width: '16rem',
            },
        },
    },
    plugins: [],
};
