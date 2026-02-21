/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    './resources/**/*.blade.php',
    './resources/**/*.js',
    './resources/**/*.vue',
  ],
  theme: {
    extend: {
      colors: {
        'azul-01': '#110d50',
        'azul-02': '#1e40af',
        'azul-03': '#2563eb',
        'azul-04': '#313566',
        'amarelo-01': '#f7dc6f',
        'amarelo-02': '#ffd700',
        'amarelo-03': '#ffeb3b',
        'brown-01': '#8b4513',
        'brown-02': '#a0522d',
        'brown-03': '#b22222',
        'brown-04': '#cd5c5c',
        'brown-05': '#534138',
      },
      animation: {
        'fade-in': 'fadeIn 1s ease-in-out',
        'fade-in-up': 'fadeInUp 1s ease-in-out',
      },
      keyframes: {
        fadeIn: {
          '0%': { opacity: '0' },
          '100%': { opacity: '1' },
        },
        fadeInUp: {
          '0%': { opacity: '0', transform: 'translateY(20px)' },
          '100%': { opacity: '1', transform: 'translateY(0)' },
        },
      },
    },
  },
  plugins: [],
};