import defaultTheme from 'tailwindcss/defaultTheme';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/**/*.blade.php',
        './resources/**/*.js',
        './resources/**/*.vue',
    ],
    theme: {
        extend: {
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                primary: '#1a3a5c',
                accent: '#2e86de',
                success: '#27ae60',
                warning: '#f39c12',
                danger: '#e74c3c',
                background: '#f4f6f8',
                card: '#ffffff',
                border: '#dce3ea',
                'text-primary': '#2c3e50',
                'text-secondary': '#7f8c8d',
            }
        },
    },
    plugins: [
        require('@tailwindcss/forms'),
    ],
};
