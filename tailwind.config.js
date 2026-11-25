import defaultTheme from 'tailwindcss/defaultTheme'
import forms from '@tailwindcss/forms'
import typography from '@tailwindcss/typography'

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './resources/views/**/*.blade.php',

        // فیلامنت — مهم
        './vendor/filament/**/*.blade.php',
        './app/Filament/**/*.php',
        './resources/css/filament/**/*.css',

        // ویجت‌ها و پکیج‌ها
        './app/Livewire/**/*.php',

        // مسیرهای لاراول
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './vendor/laravel/jetstream/**/*.blade.php',
        './storage/framework/views/*.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
        },
    },

    plugins: [
        forms,
        typography,
        require('@tailwindcss/forms'),
    ],
}
