<?php

/*

Template Name: Vitrine locale

*/

get_header();

?>

<!-- header -->

<?php if (has_post_thumbnail()) : ?>

    <section class="relative rounded-t-xl overflow-hidden">

        <?php
        the_post_thumbnail('full', [
            'class' => 'absolute top-0 left-0 w-full h-[30vh] object-cover object-[35%_65%] z-0',
            'alt'   => get_the_title()
        ]);
        ?>

        <div class="absolute inset-0 bg-black/30 pointer-events-none z-1 h-[30vh]"></div>

        <div class="relative h-[30vh] z-2">

            <div class="absolute bottom-0 container">

                <div class="relative w-fit">

                    <div class="absolute top-0 bottom-0 left-[-100vw] right-0 bg-beige rounded-tr-xl after:content-[''] after:absolute after:bottom-0 after:-right-4 after:w-4 after:h-4 after:rounded-bl-xl after:shadow-[-4px_4px_0_0_#FFFBEF]"></div>

                    <div class="relative py-6 pr-6 lg:pr-12">

                        <h1 class="text-xl sm:text-3xl lg:text-5xl font-semibold uppercase">
                            <?php the_title(); ?>
                        </h1>

                    </div>
                </div>
            </div>
        </div>

    </section>

<?php endif; ?>

<section class="bg-beige relative z-10">

    <?php

    $args = [
        "post_type"      => "vitrinelocale",
        "post_status"    => "publish",
        "posts_per_page" => 12,
        "order"          => "DESC",
        "orderby"        => "ID"
    ];

    $query = new WP_Query($args);

    if ($query->have_posts()) :

    ?>

    <div class="h-8 bg-beige"></div>

<div class="container pb-12">

    <div class="flex gap-2 mb-5 font-semibold items-center">
        <a href="<?php echo esc_url(home_url('/')); ?>" class="group relative isolate inline-block rounded-sm font-semibold text-dark px-2 py-1  transition-colors duration-300 hover:text-white">
            <span class="absolute inset-0 z-[-1] origin-left scale-x-0 rounded-sm bg-orange-flash transition-transform duration-300 ease-out group-hover:scale-x-100"></span>
            Accueil
        </a>
        <span>></span>
        <span class="text-dark font-semibold relative">Vitrine locale</span>
    </div>

    <!-- responsive du filtre de cat -->
<div id="filtre-mobile" class="relative w-full mb-5 md:hidden">

    <button
        type="button"
        id="filtre-mobile-bouton"
        aria-haspopup="listbox"
        aria-expanded="false"
        aria-controls="filtre-mobile-liste"
        class="flex w-full cursor-pointer items-center justify-between gap-4 rounded-md border-2 border-dark bg-beige px-4 py-3 text-left font-semibold text-dark transition-all duration-300">

        <span class="flex min-w-0 items-baseline gap-2">
            <span class="text-sm uppercase opacity-60">Catégorie</span>
            <span>|</span>
            <span id="filtre-mobile-valeur" class="truncate">Toutes</span>
        </span>

        <svg id="filtre-mobile-fleche" viewBox="0 0 24 24" class="size-5 shrink-0 transition-transform duration-300" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M6 9l6 6 6-6" />
        </svg>

    </button>

    <ul
        id="filtre-mobile-liste"
        role="listbox"
        hidden
        class="absolute left-0 right-0 top-full z-30 mt-3 max-h-72 overflow-y-auto rounded-md border-2 border-dark bg-beige p-1">

        <li role="presentation">
            <button type="button" role="option" data-mobile-categorie="toutes" data-nom="Toutes" aria-selected="true"
                class="flex w-full cursor-pointer items-center rounded-sm px-3 py-3 text-left font-semibold transition-colors duration-200 hover:bg-dark/10 aria-selected:bg-purple aria-selected:text-beige">
                Toutes
            </button>
        </li>

        <li role="presentation">
            <button type="button" role="option" data-mobile-categorie="Petites annonces" data-nom="Petites annonces" aria-selected="false"
                class="flex w-full cursor-pointer items-center rounded-sm px-3 py-3 text-left font-semibold transition-colors duration-200 hover:bg-dark/10 aria-selected:bg-purple aria-selected:text-beige">
                Petites annonces
            </button>
        </li>

        <li role="presentation">
            <button type="button" role="option" data-mobile-categorie="Anniversaires" data-nom="Anniversaires" aria-selected="false"
                class="flex w-full cursor-pointer items-center rounded-sm px-3 py-3 text-left font-semibold transition-colors duration-200 hover:bg-dark/10 aria-selected:bg-purple aria-selected:text-beige">
                Anniversaires
            </button>
        </li>

        <li role="presentation">
            <button type="button" role="option" data-mobile-categorie="Avis de décès" data-nom="Avis de décès" aria-selected="false"
                class="flex w-full cursor-pointer items-center rounded-sm px-3 py-3 text-left font-semibold transition-colors duration-200 hover:bg-dark/10 aria-selected:bg-purple aria-selected:text-beige">
                Avis de décès
            </button>
        </li>

        <li role="presentation">
            <button type="button" role="option" data-mobile-categorie="Offres d'emploi" data-nom="Offres d'emploi" aria-selected="false"
                class="flex w-full cursor-pointer items-center rounded-sm px-3 py-3 text-left font-semibold transition-colors duration-200 hover:bg-dark/10 aria-selected:bg-purple aria-selected:text-beige">
                Offres d'emploi
            </button>
        </li>

    </ul>

</div>

    <div role="tablist" class="hidden md:flex flex-wrap gap-2 md:gap-5 px-2 py-2 mb-5 rounded-md w-fit max-w-full bg-dark">
        <button
            type="button"
            data-categorie-bouton="toutes"
            aria-selected="true"
            class="text-beige cursor-pointer aria-selected:bg-beige aria-selected:text-dark px-4 py-2 rounded-md transition-all duration-300">
            Toutes
        </button>

        <button
            type="button"
            data-categorie-bouton="Petites annonces"
            aria-selected="false"
            class="text-beige cursor-pointer aria-selected:bg-beige aria-selected:text-dark px-4 py-2 rounded-md transition-all duration-300">
            Petites annonces
        </button>

        <button
            type="button"
            data-categorie-bouton="Anniversaires"
            aria-selected="false"
            class="text-beige cursor-pointer aria-selected:bg-beige aria-selected:text-dark px-4 py-2 rounded-md transition-all duration-300">
            Anniversaires
        </button>

        <button
            type="button"
            data-categorie-bouton="Avis de décès"
            aria-selected="false"
            class="text-beige cursor-pointer aria-selected:bg-beige aria-selected:text-dark px-4 py-2 rounded-md transition-all duration-300">
            Avis de décès
        </button>

        <button
            type="button"
            data-categorie-bouton="Offres d'emploi"
            aria-selected="false"
            class="text-beige cursor-pointer aria-selected:bg-beige aria-selected:text-dark px-4 py-2 rounded-md transition-all duration-300">
            Offres d'emploi
        </button>

    </div>

</div>

        <div class="grid grid-cols-1 gap-12 lg:grid-cols-3 lg:gap-15 xl:grid-cols-4 pb-5 container bg-beige">

            <?php while ($query->have_posts()) : $query->the_post(); ?>

                <?php

                $vitrine_image_rep = get_field("vitrine-image-rep");
                $vitrine_liste = get_field("vitrine-liste");

                $premiere_image = null;

                if (is_array($vitrine_image_rep) && !empty($vitrine_image_rep)) {
                    $premiere_image = $vitrine_image_rep[0]["vitrine-image"] ?? null;
                }

                $cat_color = function_exists('wd_couleur_actu')
                    ? wd_couleur_actu($vitrine_liste)
                    : '#FFFBEF';

                ?>

                    <article data-categorie="<?php echo esc_attr(is_array($vitrine_liste) ? implode(',', $vitrine_liste) : $vitrine_liste); ?>" style="--cat-color: <?php echo esc_attr($cat_color); ?>" class="relative text-beige bg-(--cat-color) sm:bg-transparent sm:text-dark sm:hover:bg-purple sm:hover:text-beige transition-all duration-300 hover:cursor-pointer group rounded-sm overflow-hidden">

                    <a href="<?php the_permalink(); ?>" class="absolute inset-0 z-10" aria-label="<?php echo esc_attr(get_the_title()); ?>"></a>


                        <div class="w-full h-60 object-cover relative overflow-hidden">
                        <?php the_post_thumbnail('medium'); ?>

                    <div class="absolute bottom-0 left-0 z-20 pointer-events-none px-4 py-1 rounded-tr-sm
                        bg-(--cat-color)
                        sm:bg-beige
                        sm:group-hover:bg-purple
                        transition-all duration-300

                        after:content-['']
                        after:absolute after:bottom-0 after:-right-3
                        after:w-3 after:h-3 after:rounded-bl-md
                        after:shadow-[-3px_3px_0_0_var(--cat-color)]
                        sm:after:shadow-[-3px_3px_0_0_#FFFBEF]
                        sm:group-hover:after:shadow-[-3px_3px_0_0_#A768F4]

                        before:content-['']
                        before:absolute before:-top-3 before:left-0
                        before:w-3 before:h-3 before:rounded-bl-md
                        before:shadow-[-3px_3px_0_0_var(--cat-color)]
                        sm:before:shadow-[-3px_3px_0_0_#FFFBEF]
                        sm:group-hover:before:shadow-[-3px_3px_0_0_#A768F4]">

                        <span class="text-sm uppercase font-semibold text-beige sm:text-dark sm:group-hover:text-beige transition-all duration-300">
                            <?php
                            if (is_array($vitrine_liste)) {
                                echo esc_html(implode(", ", $vitrine_liste));
                            } else {
                                echo esc_html($vitrine_liste ?? "");
                            }
                            ?>
                        </span>

                    </div>

                        </div>

                    <div class="my-6 mx-3 justify-end">

                        <p class="text-lg sm:text-xl md:text-2xl font-semibold whitespace-normal mb-5 leading-tight">

                            <?php the_title(); ?>

                        </p>

                        <p class="mb-5 opacity-80">

                            <?php echo esc_html(wp_trim_words(get_the_excerpt(), 15, " [...]")); ?>

                        </p>

                    </div>

                </article>

            <?php endwhile; ?>

            <?php wp_reset_postdata(); ?>

        </div>

    <?php endif; ?>

</section>

<script>
(function () {

    const boutons = document.querySelectorAll("[data-categorie-bouton]");
    const cartes = document.querySelectorAll("[data-categorie]");

    const boite = document.getElementById("filtre-mobile");
    const boutonMobile = document.getElementById("filtre-mobile-bouton");
    const valeurMobile = document.getElementById("filtre-mobile-valeur");
    const flecheMobile = document.getElementById("filtre-mobile-fleche");
    const listeMobile = document.getElementById("filtre-mobile-liste");
    const optionsMobile = listeMobile.querySelectorAll("[data-mobile-categorie]");

    function ouvrirFiltre() {
        listeMobile.hidden = false;
        boutonMobile.setAttribute("aria-expanded", "true");
        flecheMobile.classList.add("rotate-180");
    }

    function fermerFiltre() {
        listeMobile.hidden = true;
        boutonMobile.setAttribute("aria-expanded", "false");
        flecheMobile.classList.remove("rotate-180");
    }

    boutonMobile.addEventListener("click", function () {
        if (listeMobile.hidden) {
            ouvrirFiltre();
        } else {
            fermerFiltre();
        }
    });

    document.addEventListener("click", function (e) {
        if (!boite.contains(e.target)) {
            fermerFiltre();
        }
    });

    document.addEventListener("keydown", function (e) {
        if (e.key === "Escape") {
            fermerFiltre();
            boutonMobile.focus();
        }
    });

    function afficherCategorie(nom, label) {

        boutons.forEach(function (bouton) {
            bouton.setAttribute(
                "aria-selected",
                bouton.dataset.categorieBouton === nom ? "true" : "false"
            );
        });

        optionsMobile.forEach(function (option) {
            option.setAttribute(
                "aria-selected",
                option.dataset.mobileCategorie === nom ? "true" : "false"
            );
        });

        valeurMobile.textContent = label;

        cartes.forEach(function (carte) {

            const categories = carte.dataset.categorie.split(",");

            if (nom === "toutes" || categories.includes(nom)) {
                carte.hidden = false;
            } else {
                carte.hidden = true;
            }

        });

    }

    boutons.forEach(function (bouton) {
        bouton.addEventListener("click", function () {
            afficherCategorie(
                bouton.dataset.categorieBouton,
                bouton.textContent.trim()
            );
        });
    });

    optionsMobile.forEach(function (option) {
        option.addEventListener("click", function () {
            afficherCategorie(
                option.dataset.mobileCategorie,
                option.dataset.nom
            );

            fermerFiltre();
        });
    });

    afficherCategorie("toutes", "Toutes");

})();
</script>

<?php get_footer(); ?>