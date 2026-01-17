document.addEventListener('DOMContentLoaded', () => {

    const links = document.querySelectorAll('.nav-link:not(.logout)');

    links.forEach(link => {
        link.addEventListener('click', e => {

            const href = link.getAttribute('href');
            if (!href || href.startsWith('#')) return;

            e.preventDefault();

            document.body.classList.add('page-leave');

            setTimeout(() => {
                window.location.href = href;
            }, 280); 
        });
    });

    document.addEventListener('DOMContentLoaded', () => {


    const navLinks = document.querySelectorAll(
        '.nav-link:not(.logout):not([target="_blank"])'
    );

    navLinks.forEach(link => {
        link.addEventListener('click', e => {

            const href = link.getAttribute('href');

            if (!href || href.startsWith('#') || href.startsWith('javascript')) {
                return;
            }

            e.preventDefault();

            document.body.classList.add('page-leave');

            setTimeout(() => {
                window.location.href = href;
            }, 250);
        });
    });

});

});
