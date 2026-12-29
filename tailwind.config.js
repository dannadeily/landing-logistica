/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    "./*.php",
    "./assets/**/*.{html,js,php}",
  ],
  theme: {
    extend: {
      // Fuentes personalizadas con nombres en kebab-case
      fontFamily: {
        'horizondrift-regular': ['"horizondrift-regular"', 'sans-serif'],

      },

      // Colores personalizados
      colors: {
        primary: {
          DEFAULT: '#15656A',       // base
          light: '#2C7D82',         // hover/fondo
          dark: '#51BDCB',          // botones activos
          lighter: '#3EA4AF',       // tarjetas/fondos suaves
          darker: '#0A2C2E',        // bordes/sombras
          purple: '#6C2A87',
          purple2: '#9E68B4',
          accent: '#FF7A1A',         // botones, iconos, texto sobre fondo oscuro
          'accent-dark': '#B84A05',  // texto naranja sobre fondo claro
          'accent-light': '#FFC59A',
          cream: '#FFF6EF',
          navy: '#0B1F3A',
          'navy-light': '#14305A',
          slate: '#4A5768',          // texto secundario sobre blanco
          mist: '#A9B6C8',           // texto secundario sobre azul
        },
      },

      // Sombras
      boxShadow: {
        box: "0px 0px 2px 0px rgba(0, 0, 0, 0.25)",
        box2: "0px 0px 4px 0px rgba(0, 0, 0, 0.25)",
        accent: "0px 8px 28px 0px rgba(255, 122, 26, 0.45)", // hover naranja de las tarjetas
      },

      borderRadius: {
        '4': '4px',
        '8': '8px',
        '10': '10px',
        '12': '12px',
        '16': '16px',
        '20': '20px',
        '40': '40px',
        '50': '50px',
        '60': '60px',
      },

      container: {
        center: true,
        screens: {
          xs: '100%',
          md: '768px',
          lg: '1024px',     // ← corregido
          xl: '1280px',
          '2xl': '1536px',
          '3xl': '1600px',
        },
        padding: {
          DEFAULT: '1rem', // móviles
          md: '50px',
          lg: '50px',     // laptops >= 1024px
          xl: '60px',
          '2xl': '100px',
          '3xl': '50px',
        },
      },

      screens: {
        xs: '480px',
        sm: '640px',
        md: '768px',
        lg: '1024px',     // ← corregido
        xl: '1280px',
        '2xl': '1536px',
        '3xl': '1600px',
      },
    },
  },
  plugins: [],
}
