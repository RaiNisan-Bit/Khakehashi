/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    "./*.php",               
    "./inc/**/*.php",        
    "./template-parts/**/*.php", 
    "./js/**/*.js",          
  ],
  theme: {
    extend: {
      colors: {
        // --- Education Theme Colors ---
        'brandOrange': '#EC4724', 
        'brandblue': '#5F849A',
        'grayv-900': '#1A1A1A',
        'blue-800': '#1877F2',
        'green-900': '#1d763d',

        // --- Travel Theme Colors ---
        navy: { DEFAULT: '#1a2d4f', mid: '#1e3a6e' },
        brand: { DEFAULT: '#2a6db5', light: '#4a9fd4' },
        sky: '#b8d9f0',
        offwhite: '#f8f9fb',
        lgray: '#f0f4f8',
        mgray: '#e2eaf2',
        muted: '#5c7a96',
        tlight: '#8eaac5',
        gold: '#c9a84c',
      },
      fontFamily: {
        // --- Plus Jakarta Sans थपिएको ---
        jakarta: ['"Plus Jakarta Sans"', 'sans-serif'],
        // --- Travel Fonts ---
        playfair: ['"Playfair Display"', 'serif'],
        dm: ['"DM Sans"', 'sans-serif'],
        cormorant: ['"Cormorant Garamond"', 'serif'],
      },
      transitionTimingFunction: {
        smooth: 'cubic-bezier(0.25, 0.46, 0.45, 0.94)',
      },
    },
  },
  plugins: [],
}