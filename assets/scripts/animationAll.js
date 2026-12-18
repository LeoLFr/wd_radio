document.addEventListener("DOMContentLoaded", () => {

    const blobs = [
        { selector: '.blob-purple',   x: '-15vw', y: '25vh',  scale: 1.3, duration: 5  },
        { selector: '.blob-orange',   x: '20vw',  y: '-25vh', scale: 1.5, duration: 7 },
        { selector: '.blob-yellow',   x: '-30vw', y: '-25vh', scale: 1.6, duration: 4  },
        { selector: '.blob-dark',     x: '20vw',  y: '20vh',  scale: 1.4, duration: 6 },
        { selector: '.blob-purple-2', x: '15vw',  y: '-15vh', scale: 1.3, duration: 4 },
    ];

    blobs.forEach((blob) => {
        gsap.to(blob.selector, {
            x: blob.x,
            y: blob.y,
            scale: blob.scale,

            duration: blob.duration,
            ease: 'sine.inOut',
            repeat: -1,
            yoyo: true,
        });
    });

});

document.addEventListener("DOMContentLoaded", () => {

    const split = SplitText.create(".texte-stagger", {
        type: "chars"
    });

    gsap.from(split.chars, {
        y: 100,
        opacity: 0,
        stagger: 0.02,
        duration: 0.4,
        delay: 0.7,
        ease: "back.out(0.8)"
    });

gsap.registerPlugin(ScrollTrigger);

    gsap.utils.toArray('.fade-in').forEach((element) => {
        gsap.from(element, {
            y: 20,
            opacity: 0,
            duration: 0.5,
            scrollTrigger: {
                trigger: element,
                start: 'top 80%',
                end: 'top 50%',
                toggleActions: 'play none none none',
                onEnter: () => console.log('Entered viewport'),
                onLeave: () => console.log('Left viewport')
            }
        });
});
});



function initCardReveal() {

    gsap.registerPlugin(ScrollTrigger);

    const cards = gsap.utils.toArray('.card-reveal');

    if (!cards.length) return;

    gsap.set(cards, {
        opacity: 0,
        y: 20
    });

    ScrollTrigger.batch(cards, {
        start: 'top 88%',

        onEnter: (elements) => {
            gsap.to(elements, {
                opacity: 1,
                y: 0,
                duration: 0.4,
                stagger: 0.10,
                ease: 'back.out(0.8)',
                overwrite: true
            });
        },

        once: true
    });

    ScrollTrigger.refresh();
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initCardReveal);
} else {
    initCardReveal();
}

document.addEventListener("DOMContentLoaded", () => {

    gsap.registerPlugin(ScrollTrigger);

    const carousel = document.querySelector("#logos-carousel");

    if (!carousel) return;

    const premierGroupe = carousel.querySelector(".logos-group");

    if (!premierGroupe) return;

    const images = carousel.querySelectorAll("img");

    Promise.all(
        Array.from(images).map(img => {
            if (img.complete) return Promise.resolve();

            return new Promise(resolve => {
                img.addEventListener("load", resolve, { once: true });
                img.addEventListener("error", resolve, { once: true });
            });
        })
    ).then(() => {

        const largeur = premierGroupe.offsetWidth;

        if (!largeur) return;

        const animation = gsap.to(carousel, {
            x: -largeur,
            duration: 30,
            ease: "none",
            repeat: -1
        });

ScrollTrigger.create({

    onUpdate: (self) => {

        const vitesse = Math.abs(self.getVelocity());

        // Accélération plus sensible
        const acceleration = gsap.utils.clamp(
            1,
            20,
            1 + vitesse / 100
        );

        gsap.to(animation, {
            timeScale: acceleration,
            duration: 0.35,
            ease: "power3.out",
            overwrite: "auto"
        });

    },

    onStop: () => {

        gsap.to(animation, {
            timeScale: 1,
            duration: 1.2,
            ease: "power3.out",
            overwrite: "auto"
        });

    }

});

    });

});