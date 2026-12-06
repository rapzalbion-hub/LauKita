import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './app/**/*.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Poppins', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                terracotta: '#D35400',
                'warm-brown': '#8A5032',
                'soft-orange': '#FFA261',
                'dark-brown': '#402719',
                sidebar: '#4A2E1C',
                'terracotta-strong': '#C34B00',
                forest: {
                    50: '#FFF7EC',
                    100: '#F9EBDD',
                    200: '#EADCCB',
                    300: '#D9BFA7',
                    500: '#D35400',
                    600: '#A94D1C',
                    700: '#8A5032',
                    800: '#6A3D26',
                    900: '#402719',
                    950: '#2A1A12',
                },
                cream: {
                    50: '#FFFBF6',
                    100: '#FFF7EC',
                    200: '#F9EBDD',
                },
                slate: {
                    50: '#FFFCF8',
                    100: '#FFF7EC',
                    200: '#EADCCB',
                    300: '#8B7562',
                    400: '#806A56',
                    500: '#806A56',
                    600: '#705B49',
                    700: '#594533',
                    800: '#402719',
                    900: '#402719',
                    950: '#25170F',
                },
                gray: {
                    50: '#FFFCF8',
                    100: '#FFF7EC',
                    200: '#EADCCB',
                    300: '#8B7562',
                    400: '#806A56',
                    500: '#806A56',
                    600: '#705B49',
                    700: '#594533',
                    800: '#402719',
                    900: '#402719',
                    950: '#25170F',
                },
                emerald: {
                    50: '#E8F5E9', 100: '#C8E6C9', 200: '#A5D6A7', 300: '#81C784',
                    400: '#66BB6A', 500: '#2E7D32', 600: '#28702C', 700: '#1F6325',
                    800: '#1B5E20', 900: '#145218', 950: '#0B3510',
                },
                sky: {
                    50: '#EFF6FF', 100: '#DBEAFE', 200: '#BFDBFE', 300: '#93C5FD',
                    400: '#60A5FA', 500: '#3B82F6', 600: '#2563EB', 700: '#1D4ED8',
                    800: '#1E40AF', 900: '#1E3A8A', 950: '#172554',
                },
                blue: {
                    50: '#EFF6FF', 100: '#DBEAFE', 200: '#BFDBFE', 300: '#93C5FD',
                    400: '#60A5FA', 500: '#3B82F6', 600: '#2563EB', 700: '#1D4ED8',
                    800: '#1E40AF', 900: '#1E3A8A', 950: '#172554',
                },
                indigo: {
                    50: '#FFF7EC', 100: '#F9EBDD', 200: '#EADCCB', 300: '#D9BFA7',
                    400: '#B77B58', 500: '#8A5032', 600: '#774329', 700: '#6A3D26',
                    800: '#542F1E', 900: '#402719', 950: '#2A1A12',
                },
                orange: {
                    50: '#FFFBF6', 100: '#FFF1E6', 200: '#FFD1B4', 300: '#FFB178',
                    400: '#F58235', 500: '#D35400', 600: '#B44600', 700: '#923800',
                    800: '#702B00', 900: '#552100', 950: '#2C1100',
                },
                amber: {
                    50: '#FFFBEB', 100: '#FFF4D6', 200: '#FDE7A7', 300: '#F4C66A',
                    400: '#F8B72C', 500: '#F59E0B', 600: '#D98906', 700: '#A85B08',
                    800: '#85490B', 900: '#78350F', 950: '#451A03',
                },
                red: {
                    50: '#FEF2F2', 100: '#FEE2E2', 200: '#FECACA', 300: '#FCA5A5',
                    400: '#F87171', 500: '#EF4444', 600: '#DC2626', 700: '#B91C1C',
                    800: '#991B1B', 900: '#7F1D1D', 950: '#450A0A',
                },
            },
        },
    },

    plugins: [forms],
};
