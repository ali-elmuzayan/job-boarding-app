import Alpine from 'alpinejs';

window.Alpine = Alpine;

document.addEventListener('alpine:init', () => {
    Alpine.store('theme', {
        dark: document.documentElement.classList.contains('dark'),

        init() {
            this.apply();
        },

        toggle() {
            this.dark = !this.dark;

            localStorage.setItem(
                'theme',
                this.dark ? 'dark' : 'light'
            );

            this.apply();
        },

        apply() {
            document.documentElement.classList.toggle(
                'dark',
                this.dark
            );
        }
    });

    Alpine.store('theme').init();
});

Alpine.start();