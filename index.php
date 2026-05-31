<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cellule Gamma.</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
<?php require_once 'includes/header.php'; ?>
<main id="main-viewer">
    <div class="viewer-trigger">
        <div class="viewer">
            <div class="parts"></div>
            <div class="parts"></div>
            <div class="parts"></div>

            <div class="text">
                <div class="left">
                    <h1>Aurora.</h1>
                    <p>Kepler-425c, plus grande, plus ancienne, mais étrangement familière.</p>
                </div>
                <a href="#" class="CTA">Journal de missions</a>
            </div>

            <video autoplay loop muted playsinline class="kepler">
                <source src="./images/Animation/output.webm" type="video/webm">
                <img src="./images/Planet.png" alt="Kepler">
            </video>
        </div>
    </div>
</main>
<div class="hero">
    <div class="hero-content">
        <h1>Mission AURORA</h1>
        <p>A des milliers d’années-lumières de la Terre, une planète nous attend. Kepler-425c, plus grande, plus
            ancienne, mais étrangement familière. Depuis le centre de contrôle aurora, nous pilotons l’une des
            expéditions les plus ambitieuses de l’histoire humaine : atteindre ce monde lointain, l’observer, le
            comprendre, et répondre à la question qui nous hante depuis toujours.
            L'être humain peut-il y vivre ?
            Tout a commencé par un signal. puis des données, puis des images. Aujourd’hui, notre vaisseau fend le vide
            interstellaire, porteur des espoirs de toute une civilisation. A bord, un équipage d'élite : scientifiques,
            ingénieurs, explorateurs, scrutant chaque donnée, chaque variations atmosphérique, chaque indice que
            Kepler-425c nous livre.
        </p>
    </div>
</div>
<div id="propos">
    <h2>À propos</h2>
    <p>
        La cellule Gamma est ici pour vous embarquer dans cette aventure. We sommes les narrateurs de la mission :
        nous recevons les transmissions, nous les décryptons, et nous vous les restituons en temps réel. Chaque
        signal capté, chaque image reçue, chaque découverte, vous en serez les premiers témoins.
        pas de jargon, pas de formules obscures, juste la science, rendue vivante.
    </p>
</div>

<?php require_once 'includes/footer.php'; ?>

<script src="https://unpkg.com/@studio-freight/lenis@1.0.36/dist/lenis.min.js"></script>
<script>
    const lenis = new Lenis({
        duration: 1.2,
        smoothWaveform: true
    });

    function raf(time) {
        lenis.raf(time);
        requestAnimationFrame(raf);
    }
    requestAnimationFrame(raf);

    const header = document.querySelector('header');
    const mainContainer = document.getElementById('main-viewer');
    const viewer = document.querySelector('main .viewer');
    const viewerText = document.querySelector('main .viewer .text');
    const kepler = document.querySelector('.kepler');
    const parts = document.querySelectorAll('main .viewer .parts');
    const hero = document.querySelector('.hero');
    const heroContent = document.querySelector('.hero-content');

    const CONFIG = {
        startScroll: 90,
        startScrollCenter: 300,
        fadeStart: 400,
        fadeEnd: 600,
        zoomTriggerPoint: 620,
        baseZoomSpeed: 1.2,
        fillingSpeed: 2,
        mouseEase: 0.05
    };

    let latestScrollY = 0;

    let currentX = 0, currentY = 0;
    let targetX = 0, targetY = 0;
    let currentPercentage = 0;
    let currentPercentageCenter = 0;
    let currentZoomProgress = 0;
    let hasFinishedZoom = false;
    let isResetting = false;

    const lerp = (start, end, amt) => (1 - amt) * start + amt * end;

    lenis.on('scroll', (e) => {
        if (isResetting) return;

        latestScrollY = window.scrollY;

        if (header) {
            if (e.direction === 1 && latestScrollY > 100) {
                header.classList.add('hidden');
            } else if (e.direction === -1) {
                header.classList.remove('hidden');
            }
        }

        if (e.direction === -1 && latestScrollY < 10 && hasFinishedZoom && !isResetting) {
            isResetting = true;

            if (heroContent) {
                heroContent.classList.remove('visible');
            }

            if (hero) {
                hero.classList.add('fade-out');
            }

            setTimeout(() => {
                if (mainContainer) mainContainer.classList.remove('fully-zoomed-cleanup');
                if (viewer) {
                    viewer.classList.remove('hidden-view');
                    viewer.classList.add('fade-in-view');

                    const targetScaleX = window.innerWidth / (viewer.offsetWidth / 3);
                    const targetScaleY = window.innerHeight / viewer.offsetHeight;
                    const maxRequiredScale = Math.max(targetScaleX, targetScaleY) * 1.02;

                    viewer.style.setProperty('--zoom-progress', '1');
                    viewer.style.setProperty('--zoom-scale', maxRequiredScale);
                }

                if (hero) {
                    hero.classList.remove('fade-out');
                }

                window.scrollTo(0, 0);
                lenis.scrollTo(0, { immediate: true });
                latestScrollY = 0;
            }, 300);
        }
    });

    if (kepler) {
        window.addEventListener('mousemove', (e) => {
            if (latestScrollY > CONFIG.fadeEnd) return;

            const mouseX = (e.clientX - window.innerWidth / 2) / (window.innerWidth / 2);
            const mouseY = (e.clientY - window.innerHeight / 2) / (window.innerHeight / 2);

            targetX = mouseX * 60;
            targetY = mouseY * 20;
        });

        function updateGlobalAnimation() {
            if (isResetting && hasFinishedZoom) {
                const currentSpeed = CONFIG.baseZoomSpeed * (1 + (currentZoomProgress / 50));
                currentZoomProgress = Math.max(0, currentZoomProgress - currentSpeed);

                if (viewer) {
                    const normProgress = currentZoomProgress / 100;
                    const targetScaleX = window.innerWidth / (viewer.offsetWidth / 3);
                    const targetScaleY = window.innerHeight / viewer.offsetHeight;
                    const maxRequiredScale = Math.max(targetScaleX, targetScaleY) * 1.02;
                    const finalScale = lerp(1, maxRequiredScale, normProgress);

                    viewer.style.setProperty('--zoom-progress', normProgress);
                    viewer.style.setProperty('--zoom-scale', finalScale);

                    if (viewerText) viewerText.style.opacity = 1 - normProgress;
                }

                if (currentZoomProgress <= 0) {
                    hasFinishedZoom = false;
                    isResetting = false;
                    currentPercentage = 0;
                    currentPercentageCenter = 0;

                    if (viewer) {
                        viewer.classList.remove('fade-in-view');
                    }
                    if (parts[0] && parts[1] && parts[2]) {
                        parts[0].style.backgroundImage = 'none';
                        parts[1].style.backgroundImage = 'none';
                        parts[2].style.backgroundImage = 'none';
                    }
                    if (kepler) {
                        kepler.style.opacity = '1';
                        kepler.style.visibility = 'visible';
                        kepler.style.transform = `translate(-50%, 45%)`;
                    }
                }

                requestAnimationFrame(updateGlobalAnimation);
                return;
            }

            if (hasFinishedZoom) {
                requestAnimationFrame(updateGlobalAnimation);
                return;
            }

            const scrollY = latestScrollY;

            if (scrollY <= CONFIG.fadeEnd) {
                currentX = lerp(currentX, targetX, CONFIG.mouseEase);
                currentY = lerp(currentY, targetY, CONFIG.mouseEase);
                kepler.style.transform = `translate(calc(-50% + ${currentX}px), calc(45% + ${currentY}px))`;
            }

            if (scrollY >= CONFIG.fadeStart) {
                const progress = Math.max(0, Math.min(1, (scrollY - CONFIG.fadeStart) / (CONFIG.fadeEnd - CONFIG.fadeStart)));
                const opacityValue = 1 - progress;
                kepler.style.opacity = opacityValue;
                kepler.style.visibility = opacityValue <= 0 ? 'hidden' : 'visible';
            } else {
                kepler.style.opacity = 1;
                kepler.style.visibility = 'visible';
            }

            if (scrollY >= CONFIG.zoomTriggerPoint) {
                const accelerationFactor = 1 + (currentZoomProgress / 35);
                currentZoomProgress = Math.min(100, currentZoomProgress + (CONFIG.baseZoomSpeed * accelerationFactor));
            } else {
                currentZoomProgress = Math.max(0, currentZoomProgress - CONFIG.baseZoomSpeed * 2);
            }

            if (currentZoomProgress >= 100) {
                hasFinishedZoom = true;
                if (viewer) {
                    if (viewerText) viewerText.style.opacity = '0';
                    viewer.classList.add('hidden-view');
                }
                if (mainContainer) {
                    mainContainer.classList.add('fully-zoomed-cleanup');
                }
                window.scrollTo(0, 0);
                lenis.scrollTo(0, { immediate: true });

                setTimeout(() => {
                    if (heroContent) {
                        heroContent.classList.add('visible');
                    }
                }, 300);

                requestAnimationFrame(updateGlobalAnimation);
                return;
            }

            if (viewer) {
                const normProgress = currentZoomProgress / 100;
                const targetScaleX = window.innerWidth / (viewer.offsetWidth / 3);
                const targetScaleY = window.innerHeight / viewer.offsetHeight;
                const maxRequiredScale = Math.max(targetScaleX, targetScaleY) * 1.02;
                const finalScale = lerp(1, maxRequiredScale, normProgress);

                viewer.style.setProperty('--zoom-progress', normProgress);
                viewer.style.setProperty('--zoom-scale', finalScale);

                if (viewerText) {
                    viewerText.style.opacity = 1 - normProgress;
                }
            }

            currentPercentage = (scrollY >= CONFIG.startScroll) ? Math.min(100, currentPercentage + CONFIG.fillingSpeed) : Math.max(0, currentPercentage - CONFIG.fillingSpeed);
            currentPercentageCenter = (scrollY >= CONFIG.startScrollCenter) ? Math.min(100, currentPercentageCenter + CONFIG.fillingSpeed) : Math.max(0, currentPercentageCenter - CONFIG.fillingSpeed);

            if (parts[0] && parts[2]) {
                const bgOuter = `linear-gradient(to top, var(--c-black) ${currentPercentage}%, transparent ${currentPercentage}%)`;
                parts[0].style.backgroundImage = bgOuter;
                parts[2].style.backgroundImage = bgOuter;
            }
            if (parts[1]) {
                parts[1].style.backgroundImage = `linear-gradient(to top, var(--c-black) ${currentPercentageCenter}%, transparent ${currentPercentageCenter}%)`;
            }

            requestAnimationFrame(updateGlobalAnimation);
        }

        requestAnimationFrame(updateGlobalAnimation);
    }
</script>

</body>
</html>