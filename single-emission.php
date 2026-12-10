<?php

get_header();

$formater_heure = function ($heure) {
    if ($heure === "24:00") {
        return "minuit";
    }
    return str_replace(":", "h", $heure);
};

?>

<section class="bg-beige relative">

    <div class="h-[15vh]"></div>

    <?php while (have_posts()) : the_post(); ?>

        <?php

            // Les champs SCF de l'émission
            $emission_jours = get_field("emission-jours");
            $emission_debut = get_field("emission-debut");
            $emission_fin = get_field("emission-fin");
            $emission_animateur = get_field("emission-animateur");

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

            $horaire = "";

            if ($emission_debut) {
                $horaire = $formater_heure($emission_debut);

                if ($emission_fin) {
                    $horaire .= " à " . $formater_heure($emission_fin);
                }
            }

            $jours_texte = is_array($emission_jours) ? implode(", ", $emission_jours) : "";

        ?>

        <article class="container pb-15" style="--slot-color: <?php echo esc_attr($couleur); ?>; --slot-text: <?php echo esc_attr($texte); ?>">

            <div class="flex gap-2 mb-5 font-semibold items-center">
                <a href="<?php echo esc_url(home_url('/')); ?>" class="group relative isolate inline-block rounded-sm font-semibold text-dark  px-2 py-1 transition-colors duration-300 hover:text-white">
                    <span class="absolute inset-0 z-[-1] origin-left scale-x-0 rounded-sm bg-orange-flash transition-transform duration-300 ease-out group-hover:scale-x-100"></span>
                    Accueil
                </a>
                <span>></span>
                <a href="./programmation" class="group relative isolate inline-block rounded-sm font-semibold text-dark px-2 py-1 transition-colors duration-300 hover:text-white">
                    <span class="absolute inset-0 z-[-1] origin-left scale-x-0 rounded-sm bg-orange-flash  transition-transform duration-300 ease-out group-hover:scale-x-100"></span>
                    Programmation
                </a>
                <span>></span>
                <span class="text-dark font-semibold relative">Vitrine locale</span>
            </div>

            <?php if ($periode_label) : ?>

                <div>
                    <span class="inline-block bg-(--slot-color) text-(--slot-text) px-4 py-1 rounded-full text-sm uppercase font-semibold mb-5">
                        <?php echo esc_html($periode_label); ?>
                    </span>
                </div>

            <?php endif; ?>

            <h1 class="text-5xl font-bold leading-tight mb-4 max-w-4xl">
                <?php the_title(); ?>
            </h1>

            <?php if ($emission_animateur) : ?>

                <p class="text-xl font-semibold mb-4">
                    <?php echo esc_html($emission_animateur); ?>
                </p>

            <?php endif; ?>

            <!-- jours et horaires -->
            <?php if ($jours_texte || $horaire) : ?>

                <div class="flex flex-wrap gap-3 mb-8">

                    <?php if ($jours_texte) : ?>

                        <span class="border-2 border-(--slot-color) rounded-md px-3 py-1 text-sm font-semibold">
                            <?php echo esc_html($jours_texte); ?>
                        </span>

                    <?php endif; ?>

                    <?php if ($horaire) : ?>

                        <span class="border-2 border-(--slot-color) rounded-md px-3 py-1 text-sm font-semibold">
                            <?php echo esc_html($horaire); ?>
                        </span>

                    <?php endif; ?>

                </div>

            <?php endif; ?>

            <?php if (has_post_thumbnail()) : ?>

                <div class="mb-10">
                    <?php the_post_thumbnail("large", ["class" => "w-full max-h-[60vh] object-cover rounded-md"]); ?>
                </div>

            <?php endif; ?>

            <div class="">
                <?php the_content(); ?>
            </div>

        </article>

    <?php endwhile; ?>

</section>

<?php get_footer(); ?>