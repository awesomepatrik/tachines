module.exports = {
    mode: 'jit',
    purge: [
        './resources/**/*.blade.php',
        './resources/**/*.js',
        './resources/**/*.vue',
    ],
    darkMode: false, // or 'media' or 'class'
    theme: {
        backgroundColor: theme => ({
            ...theme('colors'),
        }),
        listStyleType: {
            none: 'none',
            disc: 'disc',
        },
        screens: {
            'xxs': '360px',

            'xs': '480px',

            'sm': '640px',
            // => @media (min-width: 640px) { ... }

            'md': '768px',
            // => @media (min-width: 768px) { ... }

            'lg': '1024px',
            // => @media (min-width: 1024px) { ... }

            'xl': '1280px',
            // => @media (min-width: 1280px) { ... }

            '2xl': '1536px',
            // => @media (min-width: 1536px) { ... }
        },
        extend: {
            colors: {
                transparent: 'transparent',
                current: 'currentColor',
                white: '#FFFFFF',
                dark: '#111E34',
                gray: {
                    lightest: '#F9F9F9',
                    light: '#EEEEEE',
                    DEFAULT: '#CAD0D9'
                },
                indigo: '#003AB7',
                blue: {
                  DEFAULT: '#1d4ed8',
                  light: '#6cc1ff'
                },
                'bg-semi-75': 'rgba(0, 0, 0, 0.75)'
            },
            fontFamily: {
                headline: ['GT Eesti Pro Display, apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, "Noto Sans", sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol", "Noto Color Emoji"'],
                body: ['Nimbus Sans D OT, apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, "Noto Sans", sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol", "Noto Color Emoji"']
            },
            zIndex: {
                '-10': '-10',
            },
        },
    },
    variants: {
        extend: {
            backgroundColor: ['disabled', 'active'],
            tableLayout: ['hover', 'focus'],
        },
    },
    plugins: [
        require('@tailwindcss/forms'),
        require('@tailwindcss/aspect-ratio'),
    ],
}
