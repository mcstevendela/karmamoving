module.exports = {
  content: [
    './templates/**/*.twig',
    './scss/**/*.scss',
    '!./scss/plugins/aos.scss',
    '!./scss/aos-frontend.scss', 
    './js/**/*.js',
    // add other paths as needed
  ],
  // Add these options to reduce file watching overhead
  watchOptions: {
    poll: 1000,
    aggregateTimeout: 300,
  },
  theme: {
    fontFamily: {
      header: ['Oswald Bold', 'sans-serif'],
      'header-light': ['Roboto Medium', 'sans-serif'],
      tagline: ['Roboto Regular', 'sans-serif'],
      subtitle: ['Roboto Medium', 'sans-serif'],
      menu: ['Oswald Medium', 'sans-serif'],
      button: ['Oswald Medium', 'sans-serif'],
      body: ['Roboto Regular', 'sans-serif'],
    },
    screens: {
      xs: '343px',
      // => @media (min-width: 480px) { ... }
      sm: '640px',
      // => @media (min-width: 640px) { ... }

      md: '768px',
      // => @media (min-width: 768px) { ... }

      '2md': '991px',
      // => @media (min-width: 991px) { ... }

      lg: '1024px',
      // => @media (min-width: 1024px) { ... }

      xl: '1280px',
      // => @media (min-width: 1280px) { ... }

      '2xl': '1536px',
      // => @media (min-width: 1536px) { ... }
    },
    dropShadow: {
      '3xl': '0 35px 35px rgba(0, 0, 0, 0.25)',
      '4xl': '0 45px 65px rgba(0, 0, 0, 0.15)',
      '5xl': '8px 8px 25px rgba(0, 0, 0, 0.1)',
    },
    extend: { 
      colors: {
        primary: '#1f290b',
        secondary: '#f4cb38', //yellow
        accent: '#bb5e61',
        header: '#00153e',
        base: '#25292d',
        gray: '#708090',
        light: '#f7f7f7',
        dark: '#00153e',
        green: '#1f290b',
        grey: '#F5F6F9',
        white: '#ffffff',
        lightgray: '#F5F6F9',
        blue1: '#262626',
        darkblue: '#262626',
        grey1: '#5F6673',
        grey2: '#999999',
      },

      padding: {
        14: '56px',
        16: '64px',
        20: '80px',
        24: '96px',
        22: '22px',
        120: '120px',
        25: '25px',
        30: '30px',
      },
      margin: {
        14: '3.5rem',
        16: '4rem',
        20: '5rem',
        24: '6rem',
        80: '80px',
        '(-30)': '-30px',
      },
      height: {
        300: '300px',
        350: '350px',
        400: '400px',
        450: '450px',
        500: '500px',
        550: '550px',
        600: '600px',
        650: '650px',
        700: '700px',
        750: '750px',
        800: '800px',
        850: '850px',
        900: '900px',
        950: '950px',
        1000: '1000px',
      },
      width: {
        35: '35%',
        36: '36%',
        40: '40%',
        60: '60%',
        64: '64%',
        65: '65%',
        70: '70%',
        75: '75%',
        80: '80%',
        90: '90%',
        95: '95%',
        98: '98%',
        100: '100%',
      },
      zIndex: {
        5: '5',
      },
    },
  },
  variants: {
    extend: {},
  },
  plugins: [],
};