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

    gsap.utils.toArray('.box').forEach((box) => {
        gsap.from(box, {
            duration: 1,
            opacity: 0,
            stagger: 0.2,
            x: 20,
            scrollTrigger: {
                trigger: box,
                start: 'top 80%',
                end: 'top 50%',
                toggleActions: 'play none none none'
            }
        });
    });

    gsap.utils.toArray('.fade-in').forEach((element) => {
        gsap.from(element, {
            y: 20,
            opacity: 0,
            scrollTrigger: {
                trigger: element,
                start: 'top 80%',
                end: 'top 50%',
                toggleActions: 'play none none none',
                onEnter: () => console.log('Entered viewport'),
                onLeave: () => console.log('Left viewport')
            }
        });


// ===== Section fréquence : égaliseur rétro =====
const sectionFrequence = document.querySelector(".js-frequence");

if (sectionFrequence) {
  const scene = sectionFrequence.querySelector(".js-scene");
  const canvas = sectionFrequence.querySelector(".js-vagues");
  const ctx = canvas.getContext("2d");
  const hasard = gsap.utils.random;
  const TOUR = Math.PI * 2;

  const BARRES = 40;
  const BLOCS = 6; // nombre de blocs maximum par barre

  // couleurs du thème (avec une valeur de secours)
  const css = getComputedStyle(document.documentElement);
  const couleur = (nom, secours) => css.getPropertyValue(nom).trim() || secours;
  const orange = couleur("--OrangeFlash", "#ff5a1f");
  const orangePale = couleur("--OrangeLight", "#ffa25c");
  const beige = couleur("--Beige", "#f3e6d3");
  const couleursBlocs = [orange, orange, orange, orangePale, orangePale, beige];

  let taille = 0;

  // chaque barre garde son niveau et son « sommet » qui retombe lentement
  const barres = Array.from({ length: BARRES }, () => ({ niveau: 0, sommet: 0 }));

  // L'aléatoire contrôlé : des « coups de son » à des endroits au hasard
  const coups = Array.from({ length: 4 }, () => ({ angle: 0, force: 0 }));

  function lancerCoup(coup) {
    coup.angle = hasard(0, TOUR);
    gsap
      .timeline({ delay: hasard(0, 0.5), onComplete: () => lancerCoup(coup) })
      .to(coup, { force: hasard(0.4, 1), duration: 0.12, ease: "power2.out" })
      .to(coup, { force: 0, duration: hasard(0.5, 1.2), ease: "power2.in" });
  }

  // Interaction 1 : les barres montent près de la souris
  const souris = { angle: 0, force: 0 };
  const forceSouris = gsap.quickTo(souris, "force", { duration: 0.5, ease: "power3.out" });

  // angle du pointeur par rapport au centre
  function anglePointeur(e) {
    const zone = scene.getBoundingClientRect();
    return Math.atan2(e.clientY - zone.top - zone.height / 2, e.clientX - zone.left - zone.width / 2);
  }

  scene.addEventListener("pointermove", (e) => {
    souris.angle = anglePointeur(e);
    forceSouris(1);
  });
  scene.addEventListener("pointerleave", () => forceSouris(0));
  scene.addEventListener("pointercancel", () => forceSouris(0));

  // Interaction 2 : un clic envoie une onde qui fait le tour des deux côtés
  const onde = { angle: 0, distance: 0, force: 0 };

  scene.addEventListener("pointerdown", (e) => {
    onde.angle = anglePointeur(e);
    gsap.fromTo(onde, { distance: 0, force: 1 }, { distance: Math.PI, force: 0, duration: 1.1, ease: "power1.out", overwrite: true });
  });

  // 1 quand deux angles sont pareils, 0 quand ils sont loin
  const proche = (a, b, finesse) => Math.pow((Math.cos(a - b) + 1) / 2, finesse);

  function dessiner() {
    const centre = taille / 2;
    const depart = taille * 0.3; // rayon du premier bloc
    const pas = taille * 0.028; // distance entre deux blocs
    const largeur = taille * 0.028;
    const hauteur = taille * 0.019;

    ctx.clearRect(0, 0, taille, taille);

    // la grosse bordure rétro
    ctx.globalAlpha = 1;
    ctx.strokeStyle = beige;
    ctx.lineWidth = taille * 0.016;
    ctx.beginPath();
    ctx.arc(centre, centre, taille * 0.265, 0, TOUR);
    ctx.stroke();

    barres.forEach((barre, i) => {
      ctx.save();
      ctx.translate(centre, centre);
      ctx.rotate((i / BARRES) * TOUR);

      const allumes = Math.round(barre.niveau * BLOCS);
      const sommet = Math.min(BLOCS - 1, Math.round(barre.sommet * BLOCS));

      for (let b = 0; b < BLOCS; b++) {
        // les blocs éteints restent visibles, comme sur un vieil appareil
        ctx.globalAlpha = b < allumes || b === sommet ? 1 : 0.1;
        ctx.fillStyle = couleursBlocs[b];
        ctx.beginPath();
        ctx.roundRect(depart + b * pas, -largeur / 2, hauteur, largeur, taille * 0.004);
        ctx.fill();
      }

      ctx.restore();
    });
  }

  function animer(temps, deltaTime) {
    const secondes = deltaTime / 1000;

    barres.forEach((barre, i) => {
      const angle = (i / BARRES) * TOUR;

      // petit mouvement de fond, différent pour chaque barre
      let cible = 0.18 + 0.1 * Math.sin(temps * 2.3 + i * 1.7) * Math.sin(temps * 1.1 + i * 0.6);

      coups.forEach((coup) => (cible += proche(angle, coup.angle, 14) * coup.force * 0.7));
      cible += proche(angle, souris.angle, 18) * souris.force * 0.8;
      cible += (proche(angle, onde.angle + onde.distance, 30) + proche(angle, onde.angle - onde.distance, 30)) * onde.force;

      cible = gsap.utils.clamp(0.1, 1, cible);

      // monte vite, redescend plus doucement
      const vitesse = cible > barre.niveau ? 18 : 7;
      barre.niveau += (cible - barre.niveau) * Math.min(1, vitesse * secondes);
      barre.sommet = Math.max(barre.niveau, barre.sommet - secondes * 0.4);
    });

    dessiner();
  }

  // garde le canvas net sur tous les écrans
  new ResizeObserver(() => {
    const ratio = Math.min(window.devicePixelRatio, 2);
    taille = scene.clientWidth;
    canvas.width = canvas.height = taille * ratio;
    ctx.setTransform(ratio, 0, 0, ratio, 0, 0);
    dessiner();
  }).observe(scene);

  if (window.matchMedia("(prefers-reduced-motion: reduce)").matches) {
    barres.forEach((barre) => (barre.niveau = barre.sommet = 0.5));
  } else {
    coups.forEach(lancerCoup);

    // l'animation roule seulement quand la section est visible
    ScrollTrigger.create({
      trigger: sectionFrequence,
      start: "top bottom",
      end: "bottom top",
      onToggle: (self) => {
        if (self.isActive) gsap.ticker.add(animer);
        else gsap.ticker.remove(animer);
      },
    });
  }
}
});
});
