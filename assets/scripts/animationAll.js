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
