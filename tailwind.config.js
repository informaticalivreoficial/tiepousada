/** @type {import('tailwindcss').Config} */
module.exports = {
    content: [
        './resources/views/admin/**/*.blade.php',
        './resources/views/auth/**/*.blade.php',
        './resources/views/livewire/**/*.blade.php',
        './resources/views/web/thema-2026/**/*.blade.php',
        './app/Livewire/**/*.php',
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './vendor/livewire/livewire/src/Features/SupportFileUploads/views/*.blade.php',
    ],
    theme: {
        extend: {
            fontFamily: {
                sans: ['"Droid Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                serif: ['"Droid Serif"', 'Georgia', 'serif'],
                script: ['Yellowtail', 'cursive'],
            },
            colors: {
                // Paleta do tema público "default", preservada no thema-2026.
                tie: {
                    yellow: '#fcff66',
                    green: '#3aa04e',
                    greenDark: '#189049',
                    maroon: '#b35954',
                    dark: '#1a2632',
                    cream: '#f7f7f7',
                },
                // Paleta extraída do tema público thema-2024.
                marca: {
                    50: '#fff4ec',
                    100: '#ffe6d3',
                    200: '#ffc8a3',
                    300: '#ffa36b',
                    400: '#ff7d33',
                    500: '#ff6600',
                    600: '#e65c00',
                    700: '#bf4d00',
                    800: '#993e00',
                    900: '#7a3200',
                },
                secundaria: {
                    50: '#faf5f1',
                    100: '#f3e8df',
                    200: '#e6d1c1',
                    300: '#d6b39b',
                    400: '#c79a7c',
                    500: '#b5876d',
                    600: '#a1745b',
                    700: '#855f4b',
                    800: '#6d4f40',
                    900: '#5a4236',
                },
                escura: {
                    50: '#f2f5f7',
                    100: '#e1e7eb',
                    200: '#c4d0d8',
                    300: '#9fb1bd',
                    400: '#6f8a9b',
                    500: '#4e6b7e',
                    600: '#3d5665',
                    700: '#334653',
                    800: '#2d3e50',
                    900: '#26323f',
                },
            },
        },
    },
    plugins: [],
};
