/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    "./app/Views/**/*.php",
    "./public/js/**/*.js"
  ],
  theme: {
    extend: {
      colors: {
        primary: '#E50914', // Netflix Red
        light: '#e5e5e5',
        lighter: '#ffffff',
        dark: '#141414',    // Netflix Background
        darker: '#000000',  // Pure Black
        card: '#1F1F1F',    // Card Background
      }
    },
  },
  plugins: [],
}
