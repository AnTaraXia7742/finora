<div
    x-data="{
        dark: document.documentElement.classList.contains('dark'),

        init(){

            window.addEventListener('themeChanged', () => {

                this.dark = document.documentElement.classList.contains('dark');

            });

        }

    }"
>

    <button

        @click="window.toggleTheme()"

        class="
            flex
            h-10
            w-10
            items-center
            justify-center
            rounded-2xl
            border
            border-slate-200
            bg-white
            shadow
            transition
            hover:scale-105
        "

    >

        <span
            x-show="!dark"
            x-cloak
            class="text-xl"
        >
            🌙
        </span>

        <span
            x-show="dark"
            x-cloak
            class="text-xl"
        >
            ☀️
        </span>

    </button>

</div>