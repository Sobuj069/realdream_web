/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    './resources/views/frontend/**/*.blade.php',
    './public/frontend/js/app-core.js',
  ],
  theme: {
    extend: {
      colors: {
        'robe-black': '#000000',
        'robe-dark': '#111111',
        'robe-surface': '#FFFFFF',
        'robe-gray': '#F5F5F5',
        'robe-input': '#F1F5F9',
        'robe-border': '#E5E7EB',
        'robe-muted': '#6B7280',
        'robe-orange': '#C23600',
        'robe-orange-hover': '#9E2C00',
        'robe-discount': '#C81E2B',
        'robe-old-price': '#B91C1C',
        'robe-whatsapp': '#107A3D',
      },
      fontFamily: {
        sans: ['Inter', 'Poppins', 'system-ui', '-apple-system', 'sans-serif'],
        display: ['Poppins', 'Inter', 'sans-serif'],
      },
      boxShadow: {
        'robe-arrow': '0 2px 8px rgba(0, 0, 0, 0.12)',
        'robe-card': '0 2px 10px rgba(0, 0, 0, 0.04)',
        'robe-dropdown': '0 12px 32px rgba(0, 0, 0, 0.14)',
        'robe-float': '0 4px 16px rgba(0, 0, 0, 0.16)',
      },
      maxWidth: {
        'robe': '1380px',
      },
    },
  },
  plugins: [],
};
