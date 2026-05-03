/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
  ],
  theme: {
    extend: {
      colors: {
        'psi-red': '#DA251D',
        'psi-dark': '#9B1B15',
      }
    },
  },
  plugins: [],
}
