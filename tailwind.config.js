import defaultTheme from "tailwindcss/defaultTheme";
import forms from "@tailwindcss/forms";

// ========== IMPORT FILES FROM TAILWIND FOLDER ==========
import customSizes from "./tailwind/extend.sizes.js";
import customColors from "./tailwind/extend.colors.js";
import customBorders from "./tailwind/extend.borders.js";
import customBlurs from "./tailwind/extend.blurs.js";

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        "./vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php",
        "./storage/framework/views/*.php",
        "./resources/views/**/*.blade.php",
        "./public/assets/js/**/*.js",
    ],

    theme: {
        extend: {
            // ========== FONTS ==========
            fontFamily: {
                sans: ["Montserrat", ...defaultTheme.fontFamily.sans],
                mono: ["FiraCode", ...defaultTheme.fontFamily.mono],
            },
            // ========== CUSTOM COLORS ==========
            colors: {
                ...customColors,
            },
            // ========== CUSTOM SIZES ==========
            maxWidth: {
                ...customSizes,
            },
            // ========== CUSTOM BORDERS ==========
            borderWidth: {
                ...customBorders,
            },
            // ========== CUSTOM BLURS ==========
            blur: {
                ...customBlurs,
            },
        },
    },

    plugins: [forms],
};
