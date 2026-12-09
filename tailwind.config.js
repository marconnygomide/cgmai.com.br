/** @type {import('tailwindcss').Config} */
module.exports = {
  content: ['./public/**/*.php', './partials/**/*.php', './public/assets/js/*.js'],
  theme: {
    extend: {
      colors: {
        ink: '#090d16',
        brand: {
          900: '#1e3a8a', 700: '#1d4ed8', 600: '#2563eb',
          500: '#3b82f6', 100: '#dbeafe', 50: '#eff6ff',
        },
      },
      fontFamily: { sans: ['Inter', 'system-ui', '-apple-system', 'sans-serif'] },
    },
  },
  plugins: [],
};
