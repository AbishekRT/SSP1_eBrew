/** @type {import('tailwindcss').Config} */
module.exports = {
    content: ["./src/**/*.{html,js}"],
    theme: {
        extend: {},
    },
    plugins: [],
}

/** @type {import('tailwindcss').Config} */
module.exports = {
    content: ["./src/**/*.{html,php}"],  // Make sure Tailwind scans your PHP files!
    theme: {
        extend: {
            fontFamily: {
                lobster: ['Lobster', 'cursive']
            },
            colors: {
                brand: {
                    light: '#fcd34d',
                    DEFAULT: '#f59e0b',
                    dark: '#b45309',
                }
            }
        },
    },
    plugins: [],
}
