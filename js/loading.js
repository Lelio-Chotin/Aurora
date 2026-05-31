const loadingScreen = document.querySelector('.loadingScreen');
let numberOfDots = 0;
let isPageLoaded = false;

function genererDot() {
    if (isPageLoaded && numberOfDots === 0) return;

    if (numberOfDots < 5 && !isPageLoaded) {
        let dot = document.createElement('div');
        let classes = ['dotLight', 'dotPrimary', 'dotDark'];
        let randomClass = classes[Math.floor(Math.random() * classes.length)];
        dot.classList.add('dot');
        dot.classList.add(randomClass);

        loadingScreen.appendChild(dot);
        numberOfDots++;

        let randomX = Math.random() * (window.innerWidth - 20);
        dot.style.left = randomX + 'px';
        dot.style.top = '-100px';

        const hauteurDescente = window.innerHeight + 160;

        const animation = dot.animate([
            { transform: 'translateY(0px)' },
            { transform: `translateY(${hauteurDescente}px)` }
        ], {
            duration: 4000,
            easing: 'linear'
        });

        animation.onfinish = () => {
            dot.remove();
            numberOfDots--;
        };
    }
    let prochainDelai = Math.random() * (1500 - 200) + 200;
    setTimeout(genererDot, prochainDelai);
}

genererDot();

const minTimePromise = new Promise(resolve => setTimeout(resolve, 2000));
const loadPromise = new Promise(resolve => window.addEventListener('load', resolve));

Promise.all([minTimePromise, loadPromise]).then(() => {
    isPageLoaded = true;
    loadingScreen.classList.add('fade-out');

    loadingScreen.addEventListener('transitionend', () => {
        loadingScreen.remove();
        if (typeof lenis !== 'undefined') {
            lenis.start();
        }
    }, { once: true });
});