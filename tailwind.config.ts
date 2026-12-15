// https://tailwindcss.com/docs/configuration
import type { Config } from 'tailwindcss';
import forms from '@tailwindcss/forms';

export default {
  content: [
    './app/**/*.php',
    './resources/**/*.{php,js,ts,tsx,vue}',
    './resources/views/**/*.php',
    './public/content/themes/radicle/index.php',
  ],
  safelist: [
    'bg-emerald-600',
    'bg-emerald-50',
    'border-emerald-600',
    'border-emerald-400',
    'border-emerald-300',
    'border-gray-200',
    'border-gray-300',
    'bg-white',
    'text-white',
    'text-gray-900',
    'text-gray-700',
    'hover:border-emerald-400',
    'hover:border-emerald-300',
    'hover:border-gray-300',
    'hover:bg-emerald-50',
    'shadow-lg',
    'shadow-emerald-200',
  ],
  theme: {
    screens: {
      sm: '600px',
      md: '768px',
      nav: '861px',
      lg: '1024px',
      xl: '1280px',
    },
    container: {
      center: true,
      padding: "1rem",
    },
    body: {
      padding: "0px",
    },
    backgroundImage: {
      'hero': "url('/images/backgrounds/bg-hero.jpg?as=webp')",
    },
    extend: {
      colors: {
        inherit: 'inherit',
        current: 'currentColor',
        transparent: 'transparent',
        black: '#000',
        white: '#FFF',
        // Homepage redesign tokens (ordo-sakumlapa/DESIGN.md)
        ink: '#1C2033',
        body: '#23262F',
        muted: '#4A4E59',
        subtle: '#5B5F6B',
        faint: '#6B6F7A',
        cream: '#F7F3EC',
        accent: {
          DEFAULT: '#C2571B',
          hover: '#9A4414',
          tint: '#FBE9DD',
          light: '#E07A35',
        },
        line: {
          DEFAULT: '#ECE5D9',
          soft: '#E6DDCF',
          input: '#D9D3C7',
          dot: '#E2DACC',
        },
        ok: '#3C5A34',
      },
      fontFamily: {
        source: ['"Source Serif 4"', "Source Serif Pro", "serif"],
        serif: ['"Source Serif 4"', 'Georgia', 'serif'],
        sans: ['Inter', 'system-ui', 'sans-serif'],
      },
      maxWidth: {
        site: '1200px',
      },
      fontSize: {
        'h2': ['20px', { lineHeight: '130%' }],
        'md:h2': ['24px', { lineHeight: '130%' }],
      },
      borderRadius: {
        sm: '40px',
        md: '60px',
        lg: '80px',
      },
      borderWidth: {
        '3': '3px',
      },
    },
  },
  plugins: [
    forms,
  ],
} satisfies Config;
