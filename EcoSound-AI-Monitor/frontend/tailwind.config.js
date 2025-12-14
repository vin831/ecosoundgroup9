/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    "./src/**/*.{js,jsx,ts,tsx}",
  ],
  theme: {
    extend: {
      colors: {
        'forest-green': '#166534',
        'light-forest': '#dcfce7',
      }
    },
  },
  plugins: [],
}