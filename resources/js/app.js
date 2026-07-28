import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

/*
|--------------------------------------------------------------------------
| Theme Engine
|--------------------------------------------------------------------------
*/

const root = document.documentElement;

const savedTheme = localStorage.getItem('theme');

if (savedTheme === 'dark') {
    root.classList.add('dark');
}

if (savedTheme === 'light') {
    root.classList.remove('dark');
}

window.toggleTheme = function () {

    root.classList.toggle('dark');

    if (root.classList.contains('dark')) {

        localStorage.setItem('theme', 'dark');

    } else {

        localStorage.setItem('theme', 'light');

    }

    window.dispatchEvent(

        new CustomEvent('themeChanged')

    );

}