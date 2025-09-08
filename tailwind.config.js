module.exports = {
    content: [
        "./resources/**/*.blade.php",
        "./resources/**/*.js",
        "./resources/**/*.vue",
    ],
    // prefix: 'tw-', // Tailwind classes এখন tw- দিয়ে শুরু হবে
    corePlugins: {
        preflight: false, // Bootstrap reset এর সাথে conflict হবে না
    },
    theme: {
        extend: {},
    },
    plugins: [],
}