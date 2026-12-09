document.addEventListener("DOMContentLoaded", () => {

    const blobs = [
        { selector: '.blob-purple',   x: '-15vw', y: '25vh',  scale: 1.3, duration: 9  },
        { selector: '.blob-orange',   x: '20vw',  y: '-25vh', scale: 1.5, duration: 11 },
        { selector: '.blob-yellow',   x: '-30vw', y: '-25vh', scale: 1.6, duration: 8  },
        { selector: '.blob-dark',     x: '20vw',  y: '20vh',  scale: 1.4, duration: 12 },
        { selector: '.blob-purple-2', x: '15vw',  y: '-15vh', scale: 1.3, duration: 8 },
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
});
