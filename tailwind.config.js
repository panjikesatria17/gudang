/** @type {import('tailwindcss').Config} */
module.exports = {
    content: ["./resources/views/**/*.blade.php", "./resources/js/**/*.js"],
    theme: {
        extend: {
            colors: {
                primary: {
                    500: "#0ea5a4",
                    600: "#0c7b78",
                },
            },
        },
    },
    plugins: [],
};
