/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    "./index.php",
    "./login.php",
    "./register.php",
    "./dashboard.php",
    "./logout.php",
    "./404.php",
    "./about.php",
    "./faq.php",
    "./contact.php",
    "./includes/*.php",
    "./views/*.php",
    "./assets/js/*.js",
    "./api/*.php"
  ],
  theme: {
    extend: {
      colors: {
        'forest-green': {
          50: '#f0fdf4',
          100: '#dcfce7',
          200: '#bbf7d0',
          300: '#86efac',
          400: '#4ade80',
          500: '#22c55e',
          600: '#16a34a',
          700: '#15803d',
          800: '#166534',
          900: '#14532d',
        }
      }
    },
  },
  plugins: [
    function ({ addBase }) {
      addBase({
        'html': {
          '-webkit-text-size-adjust': '100%',
          'text-size-adjust': '100%'
        }
      })
    }
  ],
}