import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    darkMode: 'class',
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './app/Livewire/**/*.php',
        './app/Enums/**/*.php',
    ],
    theme: {
        extend: {
            fontFamily: {
                sans: ['Plus Jakarta Sans', 'Manrope', ...defaultTheme.fontFamily.sans],
                erp: ['Inter', '-apple-system', 'BlinkMacSystemFont', 'Segoe UI', 'Roboto', ...defaultTheme.fontFamily.sans],
                mono: ['JetBrains Mono', ...defaultTheme.fontFamily.mono],
                serif: ['Playfair Display', 'Georgia', ...defaultTheme.fontFamily.serif],
                display: ['Cormorant Garamond', 'Playfair Display', 'serif'],
                accent: ['Caveat', 'cursive'],
            },
            colors: {
                sembada: {
                    obsidian: '#140D08',
                    espresso: '#1F140E',
                    roast: '#2B1C14',
                    caramel: '#8B684F',
                    bronze: '#A67C52',
                    gold: '#C5A880',
                    champagne: '#EADFD5',
                    latte: '#F5EFEB',
                    cream: '#FAF7F2',
                    alabaster: '#FBF9F4',
                    border: '#E8DFD5',
                    borderDark: '#3A271C',
                    chip: '#F2ECE5',
                    muted: '#73655B',
                    subtle: '#8C7D73',
                    bark: '#4A3B32',
                    peach: '#FDE2C8',
                },
            },
            boxShadow: {
                'luxury': '0 12px 36px -8px rgba(31, 20, 14, 0.08), 0 4px 12px -2px rgba(31, 20, 14, 0.04)',
                'luxury-lg': '0 20px 48px -12px rgba(31, 20, 14, 0.12), 0 8px 20px -4px rgba(31, 20, 14, 0.06)',
                'luxury-dark': '0 16px 40px -10px rgba(0, 0, 0, 0.5), 0 0 0 1px rgba(197, 168, 128, 0.12)',
            },
        },
    },
    plugins: [forms],
};
