document.addEventListener('DOMContentLoaded', function () {
    const btn = document.getElementById('mobile-menu-toggle');
    const mobileMenu = document.getElementById('mobile-menu');
    const overlay = document.getElementById('mobile-overlay');

    if (btn && mobileMenu && overlay) {
        btn.addEventListener('click', function () {
            btn.classList.toggle('is-active');
            const expanded = btn.getAttribute('aria-expanded') === 'true';
            btn.setAttribute('aria-expanded', !expanded);
            mobileMenu.hidden = expanded;
            overlay.classList.toggle('active', !expanded);
        });

        overlay.addEventListener('click', function () {
            btn.classList.remove('is-active');
            btn.setAttribute('aria-expanded', false);
            mobileMenu.hidden = true;
            overlay.classList.remove('active');
        });
    }

    // Dropdown mobile (abre submenus ao clicar)
    document.querySelectorAll('.mobile-navigation .has-children > a').forEach(link => {
        link.addEventListener('click', function (e) {
            e.preventDefault();
            const parent = this.parentElement;
            parent.classList.toggle('open');
        });
    });
});