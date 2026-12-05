document.addEventListener("DOMContentLoaded", () => {

    const DUREE_AFFICHAGE = 4;
    const DUREE_TRANSITION = 1.5;

    const slides = gsap.utils.toArray(".slide-JS");

    if (slides.length < 2) return;

    gsap.set(slides, {
        opacity: 0,
        position: "absolute",
        inset: 0
    });

    gsap.set(slides[0], {
        opacity: 1
    });

    let index = 0;

    function allerAuSuivant() {

        const actuel = slides[index];

        index = (index + 1) % slides.length;

        const suivant = slides[index];

        gsap.to(actuel, {
            opacity: 0,
            duration: DUREE_TRANSITION,
            ease: "power2.inOut"
        });

        gsap.to(suivant, {
            opacity: 1,
            duration: DUREE_TRANSITION,
            ease: "power2.inOut",
            onComplete: () => {
                gsap.delayedCall(DUREE_AFFICHAGE, allerAuSuivant);
            }
        });
    }

    gsap.set(".texte-defilement", {
        xPercent: 0,
        force3D: true
    });

    gsap.to(".texte-defilement", {
        xPercent: -50,
        duration: 20,
        ease: "none",
        repeat: -1
    });

    const split = SplitText.create(".texte-defilement", {
        type: "chars"
    });

    gsap.from(split.chars, {
        y: 100,
        opacity: 0,
        stagger: 0.07,
        duration: 0.7,
        delay: 0.5,
        ease: "back.out(1.7)"
    });

    gsap.delayedCall(DUREE_AFFICHAGE, allerAuSuivant);

});
