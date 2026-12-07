import defaultTheme from 'tailwindcss/defaultTheme'

/** @type {import('tailwindcss').Config} */
export default {
  // quita "content": se define en @source dentro del CSS en v4
  safelist: [
    'bg-orange-100','text-orange-800',
    'bg-yellow-100','text-yellow-800',
    'bg-red-100','text-red-800',
    'bg-green-100','text-green-800',
    'rounded-full','inline-flex','items-center',
    'px-2','py-1','text-xs','font-medium',
  ],
  theme: {
    extend: {
      fontFamily: {
        sans: ['Figtree', ...defaultTheme.fontFamily.sans],
      },
    },
  },
  plugins: [], // en v4 los plugins van mejor en el CSS con @plugin, pero esto no rompe
}
