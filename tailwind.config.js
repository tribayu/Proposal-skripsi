/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
  ],
  theme: {
    extend: {
      colors: {
        'blue-sky': '#0ea5e9', // Tetap gunakan ini untuk desain SentiMap
      },
    },
  },
  plugins: [],
}
