import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';
import typography from '@tailwindcss/typography';

/*
 | Theme colors come from resources/css/theme.css (CSS variables).
 | themeScale('primary') turns --color-primary-50 … -900 into
 | primary-50 … primary-900 classes that still support opacity (bg-primary-700/20).
 */
const shades = [50, 100, 200, 300, 400, 500, 600, 700, 800, 900];
const themeColor = (name) => `rgb(var(--color-${name}) / <alpha-value>)`;
const themeScale = (name) =>
    Object.fromEntries(shades.map((shade) => [shade, themeColor(`${name}-${shade}`)]));

/** @type {import('tailwindcss').Config} */
export default {
    // Light theme only (no automatic dark mode from the device settings).
    darkMode: 'class',

    content: [
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './config/clinic.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                // Body text: Nunito Sans (clean, readable). Headings/brand: Nunito (rounded, friendly).
                sans: ['"Nunito Sans"', ...defaultTheme.fontFamily.sans],
                display: ['Nunito', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                primary: themeScale('primary'),
                accent: themeScale('accent'),
                success: themeScale('success'),
                warning: themeScale('warning'),
                danger: themeScale('danger'),
                canvas: themeColor('canvas'),
                surface: themeColor('surface'),
                line: themeColor('line'),
            },
            borderRadius: {
                control: 'var(--radius-control)',
                card: 'var(--radius-card)',
            },
        },
    },

    plugins: [forms, typography],
};
