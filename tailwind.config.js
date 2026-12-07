/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './resources/**/*.blade.php',
        './resources/**/*.js',
    ],
    theme: {
        extend: {
            colors: {
                ink: {
                    950: '#070908',
                    900: '#0B100E',
                    800: '#121A17',
                    700: '#1A2420',
                    600: '#24302B',
                },
                lime: {
                    DEFAULT: '#B8F53A',
                    soft: '#D4FF7A',
                    deep: '#8BCF1A',
                },
                mist: '#E8EDE8',
                mute: '#8A968E',
            },
            fontFamily: {
                display: ['Syne', 'system-ui', 'sans-serif'],
                sans: ['Manrope', 'system-ui', 'sans-serif'],
            },
            backgroundImage: {
                'grid-fade':
                    'linear-gradient(to right, rgba(184,245,58,0.05) 1px, transparent 1px), linear-gradient(to bottom, rgba(184,245,58,0.05) 1px, transparent 1px)',
                'hero-glow':
                    'radial-gradient(ellipse 80% 60% at 70% 20%, rgba(184,245,58,0.18), transparent 55%), radial-gradient(ellipse 50% 40% at 10% 80%, rgba(56,189,248,0.08), transparent 50%)',
            },
            boxShadow: {
                glow: '0 0 40px rgba(184,245,58,0.15)',
            },
            animation: {
                'fade-up': 'fadeUp 0.7s ease-out both',
                'fade-in': 'fadeIn 0.5s ease-out both',
                'slide-in': 'slideIn 0.45s ease-out both',
            },
            keyframes: {
                fadeUp: {
                    '0%': { opacity: '0', transform: 'translateY(18px)' },
                    '100%': { opacity: '1', transform: 'translateY(0)' },
                },
                fadeIn: {
                    '0%': { opacity: '0' },
                    '100%': { opacity: '1' },
                },
                slideIn: {
                    '0%': { opacity: '0', transform: 'translateX(-12px)' },
                    '100%': { opacity: '1', transform: 'translateX(0)' },
                },
            },
        },
    },
    plugins: [require('@tailwindcss/forms')],
};
