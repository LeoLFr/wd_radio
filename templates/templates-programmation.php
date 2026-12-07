<?php

/*

Template Name: Programmation

*/

get_header();


if (!function_exists("wd_format_heure")) {
    function wd_format_heure($heure) {
        if ($heure === "24:00") {
            return "minuit";
        }
        return str_replace(":", "h", $heure);
    }
}

if (!function_exists("wd_periode_emission")) {
    function wd_periode_emission($debut) {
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

        $emission = [
            "titre"     => get_the_title(),
            "lien"      => get_permalink(),
            "extrait"   => wp_trim_words(get_the_excerpt(), 25, " [...]"),
            "image"     => get_the_post_thumbnail_url(get_the_ID(), "large"),
            "debut"     => $emission_debut,
            "fin"       => $emission_fin,
            "animateur" => $emission_animateur
        ];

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

        <!-- onglets des jours -->
        <div role="tablist" class="flex gap-2 md:gap-5 px-2 py-2 rounded-md w-fit max-w-full overflow-x-auto bg-dark">

            <?php $premier = true; ?>

            <?php foreach ($programme as $jour => $liste) : ?>

                <button
                    type="button"
                    role="tab"
                    data-jour-bouton="<?php echo esc_attr($jour); ?>"
                    aria-selected="<?php echo $premier ? 'true' : 'false'; ?>"
                    class="text-beige cursor-pointer hover:bg-beige hover:text-dark aria-selected:bg-beige aria-selected:text-dark px-4 py-2 rounded-md transition-all duration-300">

                    <?php echo esc_html($jour); ?>
                </button>

                <?php $premier = false; ?>

            <?php endforeach; ?>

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

                    <div class="flex gap-5 md:gap-20 items-start">

                        <p class="py-6 px-2 whitespace-nowrap">
                            <?php echo esc_html($debut_texte); ?>
                        </p>

                        <div class="flex flex-col w-full">
                        <div>
                            <h2 class="text-2xl font-semibold">
                                <?php echo esc_html($emission["titre"]); ?>
                            </h2>
                        </div>

                        <div
                            style="--slot-color: <?php echo esc_attr($periode["couleur"]); ?>; --slot-text: <?php echo esc_attr($periode["texte"]); ?>"
                            class="relative flex-1 flex flex-col md:flex-row gap-5 bg-dark/10 mt-6 px-5 py-5 hover:bg-(--slot-color) hover:text-(--slot-text)">

                            <a href="<?php echo esc_url($emission["lien"]); ?>" class="absolute inset-0 z-10" aria-label="<?php echo esc_attr($emission["titre"]); ?>"></a>

                            <?php if ($emission["image"]) : ?>

                                <img
                                    src="<?php echo esc_url($emission["image"]); ?>"
                                    alt="<?php echo esc_attr($emission["titre"]); ?>"
                                    class="w-full md:w-56 h-40 md:h-auto object-cover rounded-md">

                            <?php endif; ?>

                            <div>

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

                <?php endforeach; ?>

            </div>

            <?php $premier = false; ?>

        <?php endforeach; ?>

    </div>

</section>

<script>
    (function () {
        
        // gestion des onglets des jours
        const boutons = document.querySelectorAll("[data-jour-bouton]");
        const panneaux = document.querySelectorAll("[data-jour-panneau]");

        function afficherJour(nom) {
            boutons.forEach(function (bouton) {
                bouton.setAttribute("aria-selected", bouton.dataset.jourBouton === nom ? "true" : "false");
            });

            panneaux.forEach(function (panneau) {
                panneau.hidden = panneau.dataset.jourPanneau !== nom;
            });
        }

        boutons.forEach(function (bouton) {
            bouton.addEventListener("click", function () {
                afficherJour(bouton.dataset.jourBouton);
            });
        });

        // ouvre automatique le
        const jours = ["Dimanche", "Lundi", "Mardi", "Mercredi", "Jeudi", "Vendredi", "Samedi"];
        afficherJour(jours[new Date().getDay()]);
    })();
</script>

<?php get_footer(); ?>