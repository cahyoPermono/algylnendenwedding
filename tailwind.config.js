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
        'ivory': '#FFF8F0',
        'blush': '#FFE4E1',
        'blush-soft': '#FFF0F2',
        'rose-gold': '#B76E79',
        'champagne': '#D4A574',
        'champagne-light': '#F7E7CE',
        'cherry-blossom': '#FFB7C5',
        'cherry-dark': '#E07A8B',
        'gold-accent': '#C5A55A',
        'sage': '#8A9A86',
        'charcoal': '#2D2D2D',
      },
      fontFamily: {
        'display': ['"Playfair Display"', 'serif'],
        'korean': ['"Noto Serif KR"', 'serif'],
        'body': ['"Inter"', 'sans-serif'],
        'arabic': ['"Amiri"', 'serif'],
      }
    },
  },
  plugins: [],
}
