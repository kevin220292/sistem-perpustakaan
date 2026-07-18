import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Publish/resources/views/**/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['"Amazon Ember"', '"Helvetica Neue"', 'Arial', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                primary: '#FF9900',
                'primary-hover': '#EC7211',
                'on-primary': '#FFFFFF',
                ink: '#16191F',
                'ink-muted': '#545B64',
                'ink-subdued': '#879596',
                canvas: '#FFFFFF',
                'canvas-subdued': '#F2F3F3',
                'surface-1': '#FFFFFF',
                'surface-2': '#F2F3F3',
                border: '#D5DBDB',
                'border-subtle': '#EAEDED',
                'nav-bg': '#232F3E',
                'nav-active': '#FF9900',
                'status-running': '#1D8348',
                'status-stopped': '#E74C3C',
                'status-pending': '#F39C12',
                'status-provisioning': '#3498DB',
                link: '#0073BB',
                'link-hover': '#005276',
            },
            boxShadow: {
                card: '0 1px 4px rgba(0,0,0,0.1)',
                elevated: '0 4px 12px rgba(0,0,0,0.12)',
                modal: '0 8px 40px rgba(0,0,0,0.2)',
            },
        },
    },

    plugins: [forms],
};
