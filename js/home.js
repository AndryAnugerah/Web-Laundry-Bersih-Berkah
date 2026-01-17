document.addEventListener('DOMContentLoaded', () => {

    document.querySelectorAll('.feature-slider').forEach(slider => {

        const track   = slider.querySelector('.slider-track');
        const slides  = Array.from(track.children);
        const prevBtn = slider.querySelector('.prev');
        const nextBtn = slider.querySelector('.next');

        let index = 1;
        let interval;
        const firstClone = slides[0].cloneNode(true);
        const lastClone  = slides[slides.length - 1].cloneNode(true);

        firstClone.classList.add('clone');
        lastClone.classList.add('clone');

        track.appendChild(firstClone);
        track.insertBefore(lastClone, slides[0]);

        const allSlides = track.children;
        track.style.transform = `translateX(-100%)`;

        function setTransition(on = true) {
            track.style.transition = on ? 'transform .6s ease' : 'none';
        }

        function moveTo() {
            track.style.transform = `translateX(-${index * 100}%)`;
        }

        function next() {
            if (index >= allSlides.length - 1) return;
            index++;
            setTransition(true);
            moveTo();
        }

        function prev() {
            if (index <= 0) return;
            index--;
            setTransition(true);
            moveTo();
        }

        track.addEventListener('transitionend', () => {
            if (allSlides[index].classList.contains('clone')) {
                setTransition(false);

                if (index === allSlides.length - 1) {
                    index = 1;
                }

                if (index === 0) {
                    index = allSlides.length - 2;
                }

                moveTo();
            }
        });
        function startAuto() {
            interval = setInterval(next, 4000);
        }

        function stopAuto() {
            clearInterval(interval);
        }

        nextBtn.addEventListener('click', () => {
            stopAuto();
            next();
            startAuto();
        });

        prevBtn.addEventListener('click', () => {
            stopAuto();
            prev();
            startAuto();
        });

        startAuto();
    });
    const cta = document.querySelector('.btn');

    if (cta) {
        setInterval(() => {
            cta.classList.toggle('pulse');
        }, 3000);
    }

});
