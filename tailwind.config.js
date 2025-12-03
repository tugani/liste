/** @type {import('tailwindcss').Config} */
export default {
    content: [
        "./resources/**/*.blade.php",
        "./resources/**/*.js",
        "./resources/**/*.vue",
    ],
    theme: {
        extend: {
            colors: {
                primary: {
                    DEFAULT: '#FF5A5F', 
                    50: '#FFF0F1',
                    100: '#FFDBDD',
                    500: '#FF5A5F',
                    600: '#E04E53',
                    900: '#851E22',
                },
                secondary: '#2D3748',
            },
            fontFamily: {
                heading: ['Urbanist', 'sans-serif'],
                sans: ['Inter', 'sans-serif'],
            },
            container: {
                center: true,
                padding: '1rem',
            }
        },
    },
    plugins: [],
};