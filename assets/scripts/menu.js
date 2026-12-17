
document.addEventListener("DOMContentLoaded", () => {

    gsap.registerPlugin(SplitText, CustomEase);

    CustomEase.create("menuEase", "0.8, 0, 0.1, 1");


    const boutons = document.querySelectorAll(".menu-JS");

    const boutonRecherche = document.querySelector(".recherche-JS");

    const label = document.querySelector(".menu-label");

    const menu = document.querySelector(".menu-overlay");

    const recherche = document.querySelector(".recherche-overlay");

    const barre = document.querySelector(".header-barre-JS");

    const ligneMobile1 = document.querySelector(".menu-mobile-ligne-1");
    const ligneMobile2 = document.querySelector(".menu-mobile-ligne-2");

    const inputRecherche = recherche.querySelector('input[type="search"]');

    const liens = menu.querySelectorAll("a");


    let estOuvert = false;

    let overlayActif = null;

    let barreCachee = false;

    let dernierScroll = window.scrollY;

    // INITIALISATION

    gsap.set([menu, recherche], {
        xPercent: 100,
        visibility: "visible"
    });


    gsap.to(".menu-icone-1-JS", {
        height: 18,
        duration: 0.6,
        repeat: -1,
        yoyo: true,
        delay: 0.25
    });

    gsap.to(".menu-icone-2-JS", {
        height: 25,
        duration: 0.6,
        repeat: -1,
        yoyo: true
    });

    gsap.to(".menu-icone-3-JS", {
        height: 12,
        duration: 0.6,
        repeat: -1,
        yoyo: true,
        delay: 0.05
    });



    const tl = gsap.timeline();

    tl.from(".curtain-left", {
        xPercent: -100,
        duration: 1,
        ease: "power3.inOut"
    }, 0)

    .from(".curtain-right", {
        xPercent: 100,
        duration: 1,
        ease: "power3.inOut"
    }, 0)

    .to(".content", {
        scale: 0.5,
        opacity: 0,
        ease: "back.out(1.7)"
    }, 0.5);



    function cacherBarre() {

        if (barreCachee) return;

        barreCachee = true;

        gsap.to(barre, {
            yPercent: -100,
            duration: 0.3,
            ease: "power2.out",
            overwrite: true
        });

    }


    function montrerBarre() {

        if (!barreCachee) return;

        barreCachee = false;

        gsap.to(barre, {
            yPercent: 0,
            duration: 0.3,
            ease: "power2.out",
            overwrite: true
        });

    }


    window.addEventListener("scroll", () => {

        if (estOuvert) return;

        const scrollActuel = window.scrollY;

        const difference = scrollActuel - dernierScroll;

        if (scrollActuel <= 50) {

            montrerBarre();

        } else if (difference > 0) {

            cacherBarre();

        } else if (difference < 0) {

            montrerBarre();

        }

        dernierScroll = scrollActuel;

    }, { passive: true });



    function animerIconeMobile(ouvert) {

        if (!ligneMobile1 || !ligneMobile2) return;

        gsap.to(ligneMobile1, {
            y: ouvert ? 4 : 0,
            rotation: ouvert ? 45 : 0,
            duration: 0.4,
            ease: "power2.inOut"
        });

        gsap.to(ligneMobile2, {
            y: ouvert ? -4 : 0,
            rotation: ouvert ? -45 : 0,
            duration: 0.4,
            ease: "power2.inOut"
        });

    }



    function changerLabel(nouveauTexte) {

        if (!label) return;

        gsap.killTweensOf(label);

        gsap.to(label, {

            yPercent: -100,
            opacity: 0,
            duration: 0.2,
            ease: "power2.in",

            onComplete: () => {

                label.textContent = nouveauTexte;

                gsap.fromTo(
                    label,

                    {
                        yPercent: 100,
                        opacity: 0
                    },

                    {
                        yPercent: 0,
                        opacity: 1,
                        duration: 0.25,
                        ease: "power2.out"
                    }
                );

            }

        });

    }


    function animerOuverture(overlay) {

        document.body.style.overflow = "hidden";

        montrerBarre();

        overlay.scrollTop = 0;

        gsap.to(overlay, {

            xPercent: 0,
            duration: 0.85,
            ease: "menuEase",
            overwrite: true

        });



        if (overlay === menu) {

            gsap.to(split.lines, {

                yPercent: 0,
                duration: 0.7,
                ease: "power3.out",
                stagger: 0.05,
                delay: 0.35,
                overwrite: true

            });

            changerLabel("Fermer");

            animerIconeMobile(true);

        }



        if (overlay === recherche) {

            gsap.delayedCall(0.85, () => {

                if (estOuvert && overlayActif === recherche) {

                    inputRecherche.focus();

                    const longueur = inputRecherche.value.length;

                    inputRecherche.setSelectionRange(longueur, longueur);

                }

            });

        }


        overlayActif = overlay;

        estOuvert = true;

    }



    function animerFermeture(callback) {

        if (!overlayActif) return;

        const ancienOverlay = overlayActif;

        document.body.style.overflow = "";

        if (ancienOverlay === menu) {

            gsap.killTweensOf(split.lines);

        }

        estOuvert = false;

        overlayActif = null;


        gsap.to(ancienOverlay, {

            xPercent: 100,
            duration: 0.85,
            ease: "menuEase",
            overwrite: true,

            onComplete: () => {

                if (ancienOverlay === menu) {

                    gsap.set(split.lines, {
                        yPercent: 100
                    });

                }

                if (callback) {
                    callback();
                }

            }

        });


        if (ancienOverlay === menu) {

            changerLabel("Menu");

            animerIconeMobile(false);

        }

    }



    function ouvrirMenu() {

        if (estOuvert) {

            animerFermeture(() => {

                animerOuverture(menu);

            });

        } else {

            animerOuverture(menu);

        }

    }



    function ouvrirRecherche() {

        if (estOuvert) {

            animerFermeture(() => {

                animerOuverture(recherche);

            });

        } else {

            animerOuverture(recherche);

        }

    }



    function fermerMenu() {

        animerFermeture();

    }


    const split = SplitText.create(liens, {

        type: "lines",
        mask: "lines",
        autoSplit: true,

        onSplit: (self) => {

            gsap.set(self.lines, {
                yPercent: estOuvert && overlayActif === menu ? 0 : 100
            });

        }

    });



    boutons.forEach((bouton) => {

        bouton.addEventListener("click", (e) => {

            e.preventDefault();

            if (estOuvert && overlayActif === menu) {

                fermerMenu();

            } else {

                ouvrirMenu();

            }

        });

    });



    boutonRecherche.addEventListener("click", (e) => {

        e.preventDefault();

        if (estOuvert && overlayActif === recherche) {

            fermerMenu();

        } else {

            ouvrirRecherche();

        }

    });



    document.addEventListener("keydown", (e) => {

        if (e.key === "Escape" && estOuvert) {

            fermerMenu();

        }

    });



    liens.forEach((lien) => {

        lien.addEventListener("click", () => {

            sessionStorage.setItem("menuOuvert", "1");

        });

    });


    if (sessionStorage.getItem("menuOuvert")) {

        sessionStorage.removeItem("menuOuvert");

        estOuvert = true;

        overlayActif = menu;

        gsap.set(menu, {
            xPercent: 0
        });

        gsap.set(split.lines, {
            yPercent: 0
        });

        label.textContent = "Fermer";

        document.body.style.overflow = "hidden";

        gsap.delayedCall(0.3, fermerMenu);

    }

});
