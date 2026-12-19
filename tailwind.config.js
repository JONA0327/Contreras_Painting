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
            colors: {
                brand: {
                    crimson: '#B60F26',
                    'crimson-dark': '#930C1E',
                    'crimson-light': '#FDF2F4',
                    navy: '#101840',
                    'navy-deep': '#0A102B',
                    'navy-surface': '#1A214A',
                    blue: '#3F488E',
                    'blue-light': '#EEF0FA',
                    gray: '#E1E4E5',
                    'gray-soft': '#F4F6F7',
                    body: '#5A6070',
                },
            },
            fontFamily: {
                heading: ['"Exo"', ...defaultTheme.fontFamily.sans],
                sans: ['"Inter"', ...defaultTheme.fontFamily.sans],
            },
            boxShadow: {
                card: '0 10px 30px -5px rgba(16, 24, 64, 0.08)',
                'card-hover': '0 20px 40px -10px rgba(16, 24, 64, 0.16)',
                pill: '0 8px 24px rgba(16, 24, 64, 0.10)',
            },
            borderRadius: {
                '2xl': '1rem',
                '3xl': '1.5rem',
            },
        },
    },
    plugins: [],
};
