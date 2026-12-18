<?php

/*

Template Name: Programmation

*/

get_header();

$formater_heure = function ($heure) {
    if ($heure === "24:00") {
        return "minuit";
    }
    return str_replace(":", "h", $heure);
};

if (!function_exists("wd_format_heure")) {
    function wd_format_heure($heure)
    {
        if ($heure === "24:00") {
            return "minuit";
        }
        return str_replace(":", "h", $heure);
    }
}

if (!function_exists("wd_periode_emission")) {
    function wd_periode_emission($debut)
    {
        $heure = (int) substr($debut, 0, 2);

        if ($heure < 12) {
            return "matin";
        }

        if ($heure < 18) {
            return "apres-midi";
        }

        return "soir";
    }
}

$periodes = [
    "matin"      => ["label" => "Matin",      "couleur" => "var(--OrangeFlash)", "texte" => "var(--Beige)"],
    "apres-midi" => ["label" => "Après-midi", "couleur" => "var(--Purple)",      "texte" => "var(--Beige)"],
    "soir"       => ["label" => "Soirée",     "couleur" => "var(--PurpleDark)",  "texte" => "var(--Beige)"],
];

$jours = ["Lundi", "Mardi", "Mercredi", "Jeudi", "Vendredi", "Samedi", "Dimanche"];

$programme = [];
$toutes_emissions = [];

foreach ($jours as $jour) {
    $programme[$jour] = [];
}

$query = new WP_Query([
    "post_type"      => "emission",
    "post_status"    => "publish",
    "posts_per_page" => -1
]);

if ($query->have_posts()) {

    while ($query->have_posts()) {

        $query->the_post();

        $emission_jours = get_field("emission-jours");
        $emission_debut = get_field("emission-debut");
        $emission_fin = get_field("emission-fin");
        $emission_animateur = get_field("emission-animateur");

        if (!is_array($emission_jours) || !$emission_debut) {
            continue;
        }

        $horaire = "";

        if ($emission_debut) {
            $horaire = $formater_heure($emission_debut);

            if ($emission_fin) {
                $horaire .= " à " . $formater_heure($emission_fin);
            }
        }

        $jours_texte = implode(", ", $emission_jours);

        $emission = [
            "titre"     => get_the_title(),
            "lien"      => get_permalink(),
            "extrait"   => wp_trim_words(get_the_excerpt(), 20, " [...]"),
            "image"     => get_the_post_thumbnail_url(get_the_ID(), "large"),
            "debut"     => $emission_debut,
            "fin"       => $emission_fin,
            "animateur" => $emission_animateur,
            "jours"     => $jours_texte,
            "horaire"   => $horaire
        ];

        $toutes_emissions[] = $emission;
        foreach ($emission_jours as $jour) {
            if (isset($programme[$jour])) {
                $programme[$jour][] = $emission;
            }
        }
    }

    wp_reset_postdata();
}

$jour_actuel = $jours[(int) wp_date("N") - 1];
foreach ($programme as $jour => $liste) {
    usort($programme[$jour], function ($a, $b) {
        return strcmp($a["debut"], $b["debut"]);
    });
}


$deposer_un_projet_demission = get_field("deposer-un-projet-demission");

$texte_projet_emission = $deposer_un_projet_demission["texte-projet-emission"] ?? "";
$lien_vers_le_document = $deposer_un_projet_demission["lien-vers-le-document"] ?? [];


?>

<section class="bg-beige">

    <div class="h-[15vh] bg-beige"></div>

    <!-- Fil d'Ariane -->
    <div class="flex gap-2 mb-5 font-semibold items-center container">
        <a href="<?php echo esc_url(home_url('/')); ?>" class="group relative isolate inline-block rounded-sm font-semibold text-dark px-2 py-1 transition-colors duration-300 hover:text-white">
            <span class="absolute inset-0 z-[-1] origin-left scale-x-0 rounded-sm bg-orange-flash transition-transform duration-300 ease-out group-hover:scale-x-100"></span>
            Accueil
        </a>
        <span>></span>
        <span class="text-dark font-semibold relative">Programmation</span>
    </div>

    <div class="container pb-15">

        <h2 class="text-3xl md:text-4xl mb-6 md:mb-10 font-semibold">
            Programmation
        </h2>


        <div class="flex flex-col gap-3 xl:flex-row xl:items-center xl:justify-between">

            <!-- Menu qui déroule -->
            <div id="filtre" class="relative w-full md:hidden">

                <button
                    type="button"
                    id="filtre-bouton"
                    aria-haspopup="listbox"
                    aria-expanded="false"
                    aria-controls="filtre-liste"
                    class="flex w-full cursor-pointer items-center justify-between gap-4 rounded-md border-2 border-dark bg-beige px-4 py-3 text-left font-semibold text-dark transition-all duration-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-purple">

                    <span class="flex min-w-0 items-baseline gap-2">
                        <span class="flex items-baseline gap-2">
                            <span class="text-sm uppercase opacity-60">Jour</span>
                            <span>|</span>
                        </span>
                        <span id="filtre-valeur" class="truncate"><?php echo esc_html($jour_actuel); ?></span>
                    </span>

                    <svg id="filtre-fleche" viewBox="0 0 24 24" class="size-5 shrink-0 transition-transform duration-300" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M6 9l6 6 6-6" />
                    </svg>
                </button>

                <ul
                    id="filtre-liste"
                    role="listbox"
                    hidden
                    class="mt-3 rounded-md border-2 border-dark bg-beige p-1">

                    <?php foreach ($programme as $jour => $liste) : ?>
                        <li role="presentation">
                            <button
                                type="button"
                                role="option"
                                data-valeur="<?php echo esc_attr($jour); ?>"
                                data-nom="<?php echo esc_attr($jour); ?>"
                                aria-selected="<?php echo $jour === $jour_actuel ? 'true' : 'false'; ?>"
                                class="flex w-full cursor-pointer items-center justify-between gap-3 rounded-sm px-3 py-3 text-left font-semibold transition-colors duration-200 hover:bg-dark/10 aria-selected:bg-purple aria-selected:text-beige">
                                <span><?php echo esc_html($jour); ?></span>
                                <span class="text-sm opacity-60"><?php echo count($liste); ?></span>
                            </button>
                        </li>
                    <?php endforeach; ?>

                </ul>

            </div>

            <div
                id="onglets-jours"
                role="tablist"
                class="relative hidden w-full gap-1 overflow-x-auto rounded-md bg-dark p-2 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden md:flex md:gap-2 xl:w-fit">

                <?php foreach ($programme as $jour => $liste) : ?>

                    <button
                        type="button"
                        role="tab"
                        data-jour-bouton="<?php echo esc_attr($jour); ?>"
                        aria-selected="<?php echo $jour === $jour_actuel ? 'true' : 'false'; ?>"
                        class="shrink-0 cursor-pointer rounded-md px-3 py-2 text-center text-beige transition-all duration-300 hover:bg-beige/20 aria-selected:bg-beige aria-selected:text-dark md:flex-1 md:px-4 xl:flex-none">
                        <?php echo esc_html($jour); ?>
                    </button>

                <?php endforeach; ?>

            </div>


        </div>



        <?php foreach ($programme as $jour => $liste) : ?>

            <div
                data-jour-panneau="<?php echo esc_attr($jour); ?>"
                <?php echo $jour === $jour_actuel ? '' : 'hidden'; ?>>

                <?php if (empty($liste)) : ?>

                    <p class="mt-10 opacity-70">Aucune émission prévue ce jour-là pour le moment.</p>

                <?php endif; ?>

                <?php foreach ($liste as $emission) : ?>

                    <?php

                    $periode = $periodes[wd_periode_emission($emission["debut"])];

                    $debut_texte = wd_format_heure($emission["debut"]);
                    $fin_texte = $emission["fin"] ? wd_format_heure($emission["fin"]) : "";

                    ?>

                    <div class="flex lg:gap-5 py-2 lg:first:*:mt-10 lg:last:mb-10 lg:overflow-hidden lg:flex-row flex-col first:*:mt-2 last:mb-2 gap-0">

                        <div class="lg:ml-2">
                            <p class="px-2 lg:py-20 whitespace-nowrap font-semibold gap-2 w-15 py-5">
                                <?php echo esc_html($debut_texte); ?>
                            </p>
                        </div>

                        <div style="--slot-color: <?php echo esc_attr($periode["couleur"]); ?>; --slot-text: <?php echo esc_attr($periode["texte"]); ?>"
                            class="flex flex-col w-full group card-reveal">

                            <div
                                class="bg-dark/3 py-5 px-6 rounded-t-md mb-0.5 relative">
                                <span class=" bg-(--slot-color) absolute top-0 left-0 rounded-tl-md h-full w-1"></span>
                                <h2 class="text-2xl font-semibold">
                                    <?php echo esc_html($emission["titre"]); ?>
                                </h2>
                            </div>

                            <div class="relative flex lg:flex-row flex-col gap-5 lg:bg-dark/3 lg:hover:bg-(--slot-color) bg-(--slot-color) lg:hover:shadow-sm lg:text-dark lg:hover:text-(--slot-text) text-(--slot-text) lg:h-60 h-auto overflow-hidden rounded-b-md duration-300 transition-all">

                                <?php if ($emission["image"]) : ?>

                                    <img
                                        src="<?php echo esc_url($emission["image"]); ?>"
                                        alt="<?php echo esc_attr($emission["titre"]); ?>"
                                        class="lg:w-[30vw] object-cover h-60 w-full">

                                <?php endif; ?>


                                <div class="flex flex-col lg:mt-6 lg:py-10 lg:px-5 mt-0 py-2 px-2">

                                    <a href="<?php echo esc_url($emission["lien"]); ?>" class="absolute inset-0 z-10" aria-label="<?php echo esc_attr($emission["titre"]); ?>"></a>

                                    <div class="">

                                        <p class="text-sm uppercase font-semibold opacity-80 mb-2">
                                            <?php echo esc_html($periode["label"]); ?>
                                        </p>

                                        <?php if ($emission["animateur"]) : ?>

                                            <p class="font-semibold mb-2">
                                                <?php echo esc_html($emission["animateur"]); ?>
                                            </p>

                                        <?php endif; ?>

                                        <?php if ($emission["extrait"]) : ?>

                                            <p class="mb-4 opacity-80">
                                                <?php echo esc_html($emission["extrait"]); ?>
                                            </p>

                                        <?php endif; ?>

                                        <span class="inline-block border border-current rounded-md px-3 py-1 text-sm font-semibold">
                                            <?php echo esc_html($fin_texte ? $debut_texte . " à " . $fin_texte : $debut_texte); ?>
                                        </span>

                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                <?php endforeach; ?>

            </div>



        <?php endforeach; ?>

    </div>

</section>

<?php
$programmationpub1 = get_field("programmation-pub1-728x90");
?>

<article>
    <?php if (!empty($programmationpub1)) : ?>
        <img src="<?php echo esc_url($programmationpub1["url"] ?? $programmationpub1); ?>" alt="" class="w-full object-cover fade-in">
    <?php endif; ?>

</article>

<!-- Toutes les émissions -->
<section class="bg-beige pt-12 md:pt-20">

    <div class="container">

        <h2 class="text-3xl md:text-4xl mb-6 md:mb-10 font-semibold">
            Découvrez toutes nos émissions
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">

            <?php foreach ($toutes_emissions as $emission) : ?>

                <a href="<?php echo esc_url($emission["lien"]); ?>
                    " class="card-reveal bg-dark/5 rounded-md overflow-hidden hover:bg-dark hover:text-beige hover:shadow-sm duration-300 transition-all">

                    <?php if ($emission["image"]) : ?>

                        <img
                            src="<?php echo esc_url($emission["image"]); ?>"
                            alt="<?php echo esc_attr($emission["titre"]); ?>"
                            class="w-full h-48 object-cover">

                    <?php endif; ?>

                    <div class="p-5">

                        <h3 class="text-2xl font-semibold mb-4">
                            <?php echo esc_html($emission["titre"]); ?>
                        </h3>

                        <!-- jours et horaires -->
                        <?php if ($emission["jours"] || $emission["horaire"]) : ?>

                            <div class="flex flex-wrap gap-3 mb-4">

                                <?php if ($emission["jours"]) : ?>

                                    <span class="border-2 border-(--slot-color) rounded-md px-3 py-1 text-sm font-semibold">
                                        <?php echo esc_html($emission["jours"]); ?>
                                    </span>

                                <?php endif; ?>

                            </div>

                        <?php endif; ?>

                        <?php if ($emission["animateur"]) : ?>

                            <p class="font-semibold mb-2">
                                <?php echo esc_html($emission["animateur"]); ?>
                            </p>

                        <?php endif; ?>

                        <p class="opacity-70">
                            <?php echo esc_html($emission["extrait"]); ?>
                        </p>

                    </div>

                </a>

            <?php endforeach; ?>

        </div>

    </div>
    <div>
        <div class="container mx-auto mt-16">
            <div class="bg-dark/5 p-8 md:p-12 rounded-md flex flex-col items-start md:items-center text-center">

                <div class="text-2xl md:text-3xl font-semibold mb-5">
                    <?php echo esc_html($texte_projet_emission); ?>
                </div>

                <?php if (!empty($lien_vers_le_document)) : ?>

                    <a
                        href="<?php echo esc_url($lien_vers_le_document["url"]); ?>"
                        target="<?php echo esc_attr($lien_vers_le_document["target"] ?: "_self"); ?>"
                        class="inline-bloc text-lg border-3 p-3 bg-beige font-semibold shadow-[8px_8px_0px_#000] hover:shadow-[6px_6px_0px_#000] hover:bg-orange-flash hover:border-black hover:text-beige transition-all duration-150">

                        <?php echo esc_html($lien_vers_le_document["title"]); ?>

                    </a>

                <?php endif; ?>

            </div>
        </div>
    </div>
    </div>

</section>



<script>
    (function() {

        const boite = document.getElementById("filtre");
        const bouton = document.getElementById("filtre-bouton");
        const valeur = document.getElementById("filtre-valeur");
        const fleche = document.getElementById("filtre-fleche");
        const liste = document.getElementById("filtre-liste");
        const options = document.querySelectorAll("#filtre-liste [data-valeur]");

        const onglets = document.getElementById("onglets-jours");
        const boutons = document.querySelectorAll("[data-jour-bouton]");
        const panneaux = document.querySelectorAll("[data-jour-panneau]");

        // ---------- Menu déroulant ----------

        function ouvrir() {
            liste.hidden = false;
            bouton.setAttribute("aria-expanded", "true");
            fleche.classList.add("rotate-180");
        }

        function fermer() {
            liste.hidden = true;
            bouton.setAttribute("aria-expanded", "false");
            fleche.classList.remove("rotate-180");
        }

        bouton.addEventListener("click", function() {
            liste.hidden ? ouvrir() : fermer();
        });

        document.addEventListener("click", function(e) {
            if (!boite.contains(e.target)) {
                fermer();
            }
        });

        document.addEventListener("keydown", function(e) {
            if (e.key === "Escape") {
                fermer();
                bouton.focus();
            }
        });


        function centrerOnglet(el, animer) {
            // L'écran peut être trop petit pour afficher les onglets (display: none)
            if (!el.offsetWidth) return;

            const gauche = el.offsetLeft - (onglets.clientWidth - el.offsetWidth) / 2;
            onglets.scrollTo({
                left: gauche,
                behavior: animer ? "smooth" : "auto"
            });
        }


        function afficherJour(nom, animer) {

            // Réinitialiser les animations des cartes du jour affiché
            const cartesVisibles = gsap.utils.toArray(
                `[data-jour-panneau="${nom}"] .card-reveal`
            );

            gsap.killTweensOf(cartesVisibles);

            gsap.set(cartesVisibles, {
                opacity: 0,
                y: 20
            });

            // Recalculer les positions après affichage du panneau
            requestAnimationFrame(() => {

                ScrollTrigger.refresh();

                ScrollTrigger.batch(cartesVisibles, {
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

            });

            boutons.forEach(function(b) {
                const actif = b.dataset.jourBouton === nom;
                b.setAttribute("aria-selected", actif ? "true" : "false");

                if (actif) {
                    centrerOnglet(b, animer);
                }
            });

            options.forEach(function(o) {
                const actif = o.dataset.valeur === nom;
                o.setAttribute("aria-selected", actif ? "true" : "false");

                if (actif) {
                    valeur.textContent = o.dataset.nom;
                }
            });

            panneaux.forEach(function(p) {
                p.hidden = p.dataset.jourPanneau !== nom;
            });
        }

        boutons.forEach(function(b) {
            b.addEventListener("click", function() {
                afficherJour(b.dataset.jourBouton, true);
            });
        });

        options.forEach(function(o) {
            o.addEventListener("click", function() {
                afficherJour(o.dataset.valeur, false);
                fermer();
            });
        });

        const initial = document.querySelector("#filtre-liste [aria-selected='true']");
        if (initial) {
            afficherJour(initial.dataset.valeur, false);
        }

    })();
</script>

<?php get_footer(); ?>