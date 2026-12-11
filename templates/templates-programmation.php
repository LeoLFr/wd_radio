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


        // AM = jaune et PM = violet
        $heure_debut = $emission_debut ? (int) substr($emission_debut, 0, 2) : 0;

        if (!$emission_debut) {
            $periode_label = "";
            $couleur = "var(--Purple)";
            $texte = "var(--Beige)";
        } elseif ($heure_debut < 12) {
            $periode_label = "Matin";
            $couleur = "var(--OrangeLight)";
            $texte = "var(--Dark)";
        } elseif ($heure_debut < 18) {
            $periode_label = "Après-midi";
            $couleur = "var(--Purple)";
            $texte = "var(--Beige)";
        } else {
            $periode_label = "Soirée";
            $couleur = "var(--PurpleDark)";
            $texte = "var(--Beige)";
        }



        $jours_texte = is_array($emission_jours) ? implode(", ", $emission_jours) : "";

        $toutes_emissions[] = $emission;
        foreach ($emission_jours as $jour) {
            if (isset($programme[$jour])) {
                $programme[$jour][] = $emission;
            }
        }
    }

    wp_reset_postdata();
}

foreach ($programme as $jour => $liste) {
    usort($programme[$jour], function ($a, $b) {
        return strcmp($a["debut"], $b["debut"]);
    });
}

?>

<section class="bg-beige">

    <div class="h-[15vh] bg-beige"></div>

    <div class="container pb-15">

    <h2 class="text-4xl mb-10 font-semibold">
        Programmation
    </h2>
    
    <div class="flex gap-2 mb-5 font-semibold items-center">
        <a href="<?php echo esc_url(home_url('/')); ?>" class="group relative isolate inline-block rounded-sm font-semibold text-dark  px-2 py-1 transition-colors duration-300 hover:text-white">
            <span class="absolute inset-0 z-[-1] origin-left scale-x-0 rounded-sm bg-orange-flash transition-transform duration-300 ease-out group-hover:scale-x-100"></span>
            Accueil
        </a>
        <span>></span>
        <span class="text-dark font-semibold relative">Programmation</span>
    </div>

        <div class="flex justify-between items-center">
            <!-- onglets des jours -->
            <div role="tablist" class="flex gap-2 md:gap-5 px-2 py-2 rounded-md w-fit max-w-full overflow-x-auto bg-dark">

                <?php $premier = true; ?>

                <?php foreach ($programme as $jour => $liste) : ?>

                    <button
                        type="button"
                        role="tab"
                        data-jour-bouton="<?php echo esc_attr($jour); ?>"
                        aria-selected="<?php echo $premier ? 'true' : 'false'; ?>"
                        class="text-beige cursor-pointer hover:bg-beige/70 hover:text-beige aria-selected:bg-beige aria-selected:text-dark px-2 py-2 rounded-md transition-all duration-300">

                        <?php echo esc_html($jour); ?>
                    </button>


                    <?php $premier = false; ?>

                <?php endforeach; ?>

            </div>

            <a class="bg-dark text-beige px-2 py-2 rounded-md w-fit" href="#">
                <div class="text-beige px-2 py-2 cursor-pointer hover:bg-beige/70 hover:text-beige aria-selected:bg-beige rounded-md aria-selected:text-dark">Déposez un projet d’émission</div>
            </a>
        </div>

        <?php $premier = true; ?>

        <?php foreach ($programme as $jour => $liste) : ?>

            <div
                role="tabpanel"
                data-jour-panneau="<?php echo esc_attr($jour); ?>"
                <?php echo $premier ? '' : 'hidden'; ?>>

                <?php if (empty($liste)) : ?>

                    <p class="mt-10 opacity-70">Aucune émission prévue ce jour-là pour le moment.</p>

                <?php endif; ?>

                <?php foreach ($liste as $emission) : ?>

                    <?php

                    $periode = $periodes[wd_periode_emission($emission["debut"])];

                    $debut_texte = wd_format_heure($emission["debut"]);
                    $fin_texte = $emission["fin"] ? wd_format_heure($emission["fin"]) : "";

                    ?>

                    <div class="flex lg:gap-5 py-2 lg:first:*:mt-10 lg:last:mb-10 lg:overflow-hidden lg:flex-row flex-col first:*mt-2 last:mb-2 gap-0">

                        <div class="lg:ml-2">
                            <p class="px-2 lg:py-20 whitespace-nowrap font-semibold gap-2 w-15 py-5">
                                <?php echo esc_html($debut_texte); ?>
                            </p>
                        </div>

                        <div style="--slot-color: <?php echo esc_attr($periode["couleur"]); ?>; --slot-text: <?php echo esc_attr($periode["texte"]); ?>"
                            class="flex flex-col w-full goup">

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

            <?php $premier = false; ?>

        <?php endforeach; ?>

    </div>


</section>

</div>

</section>



<!-- Toutes les émissions -->
<section class="bg-beige py-20">

    <div class="container">

        <h2 class="text-4xl mb-10 font-semibold">
            Découvrez toutes nos émissions
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">

            <?php foreach ($toutes_emissions as $emission) : ?>

                <a href="<?php echo esc_url($emission["lien"]); ?>"
                    class="bg-dark/5 rounded-md overflow-hidden hover:bg-dark hover:text-beige hover:shadow-sm duration-300 transition-all">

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

</section>



<script>
    (function() {

        // gestion des onglets des jours
        const boutons = document.querySelectorAll("[data-jour-bouton]");
        const panneaux = document.querySelectorAll("[data-jour-panneau]");

        function afficherJour(nom) {
            boutons.forEach(function(bouton) {
                bouton.setAttribute("aria-selected", bouton.dataset.jourBouton === nom ? "true" : "false");
            });

            panneaux.forEach(function(panneau) {
                panneau.hidden = panneau.dataset.jourPanneau !== nom;
            });
        }

        boutons.forEach(function(bouton) {
            bouton.addEventListener("click", function() {
                afficherJour(bouton.dataset.jourBouton);
            });
        });

        // ouvre automatique le
        const jours = ["Dimanche", "Lundi", "Mardi", "Mercredi", "Jeudi", "Vendredi", "Samedi"];
        afficherJour(jours[new Date().getDay()]);
    })();
</script>

<?php get_footer(); ?>