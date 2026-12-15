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

        $categories_vitrine = ["Petites annonces", "Anniversaires", "Avis de décès", "Offres d'emploi"];

        $compteurs = array_fill_keys($categories_vitrine, 0);

        foreach ($query->posts as $p) {

            $valeurs = get_field("vitrine-liste", $p->ID);
            $valeurs = is_array($valeurs) ? $valeurs : [$valeurs];

            foreach ($valeurs as $v) {
                if (isset($compteurs[$v])) {
                    $compteurs[$v]++;
                }
            }
        }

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

<<<<<<< HEAD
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
=======
            <!-- Menu qui déroule -->
            <div id="filtre" class="relative w-full mb-5 md:hidden">

                <button
                    type="button"
                    id="filtre-bouton"
                    aria-haspopup="listbox"
                    aria-expanded="false"
                    aria-controls="filtre-liste"
                    class="flex w-full cursor-pointer items-center justify-between gap-4 rounded-md border-2 border-dark bg-beige px-4 py-3 text-left font-semibold text-dark transition-all duration-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-purple">
>>>>>>> 1c3118f99e14a6223b39efe0fb3dcb45fb8f128c

                    <span class="flex min-w-0 items-baseline gap-2">
                        <span class="flex items-baseline gap-2">
                            <span class="text-sm uppercase opacity-60">Catégorie</span>
                            <span>|</span>
                        </span>
                        <span id="filtre-valeur" class="truncate">Toutes</span>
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

                    <li role="presentation">
                        <button
                            type="button"
                            role="option"
                            data-valeur="toutes"
                            data-nom="Toutes"
                            aria-selected="true"
                            class="flex w-full cursor-pointer items-center justify-between gap-3 rounded-sm px-3 py-3 text-left font-semibold transition-colors duration-200 hover:bg-dark/10 aria-selected:bg-purple aria-selected:text-beige">
                            <span>Toutes</span>
                            <span class="text-sm opacity-60"><?php echo count($query->posts); ?></span>
                        </button>
                    </li>

                    <?php foreach ($categories_vitrine as $cat) : ?>
                        <li role="presentation">
                            <button
                                type="button"
                                role="option"
                                data-valeur="<?php echo esc_attr($cat); ?>"
                                data-nom="<?php echo esc_attr($cat); ?>"
                                aria-selected="false"
                                class="flex w-full cursor-pointer items-center justify-between gap-3 rounded-sm px-3 py-3 text-left font-semibold transition-colors duration-200 hover:bg-dark/10 aria-selected:bg-purple aria-selected:text-beige">
                                <span><?php echo esc_html($cat); ?></span>
                                <span class="text-sm opacity-60"><?php echo (int) $compteurs[$cat]; ?></span>
                            </button>
                        </li>
                    <?php endforeach; ?>

                </ul>

            </div>


            <div
                id="onglets-categories"
                role="tablist"
                class="hidden flex-wrap gap-2 md:flex md:gap-5 px-2 py-2 mb-5 rounded-md w-fit max-w-full bg-dark">

                <button
                    type="button"
                    role="tab"
                    data-categorie-bouton="toutes"
                    aria-selected="true"
                    class="text-beige cursor-pointer aria-selected:bg-beige aria-selected:text-dark px-4 py-2 rounded-md transition-all duration-300">
                    Toutes
                </button>

                <?php foreach ($categories_vitrine as $cat) : ?>
                    <button
                        type="button"
                        role="tab"
                        data-categorie-bouton="<?php echo esc_attr($cat); ?>"
                        aria-selected="false"
                        class="text-beige cursor-pointer aria-selected:bg-beige aria-selected:text-dark px-4 py-2 rounded-md transition-all duration-300">
                        <?php echo esc_html($cat); ?>
                    </button>
                <?php endforeach; ?>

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

<<<<<<< HEAD
                    <article data-categorie="<?php echo esc_attr(is_array($vitrine_liste) ? implode(',', $vitrine_liste) : $vitrine_liste); ?>" style="--cat-color: <?php echo esc_attr($cat_color); ?>" class="relative text-beige bg-(--cat-color) sm:bg-transparent sm:text-dark sm:hover:bg-purple sm:hover:text-beige transition-all duration-300 hover:cursor-pointer group rounded-sm overflow-hidden">
=======
<<<<<<< HEAD
                <article
                    data-categorie="<?php echo esc_attr(is_array($vitrine_liste) ? implode(',', $vitrine_liste) : $vitrine_liste); ?>"
                    style="--cat-color: <?php echo esc_attr($cat_color); ?>"
                    class="relative hover:bg-(--cat-color) duration-300 transition-all hover:text-white hover:cursor-pointer group rounded-md">
=======
                    <article data-categorie="<?php echo esc_attr(is_array($vitrine_liste) ? implode(',', $vitrine_liste) : $vitrine_liste); ?>" style="--cat-color: <?php echo esc_attr($cat_color); ?>" class="relative text-beige bg-(--cat-color) sm:bg-transparent sm:text-dark sm:hover:bg-(--cat-color) duration-300 transition-all sm:hover:text-beige hover:cursor-pointer group rounded-md">
>>>>>>> f6e93f27cf4a5d2c1fcdb4f42e703982c805ad54
>>>>>>> 1c3118f99e14a6223b39efe0fb3dcb45fb8f128c

                    <a href="<?php the_permalink(); ?>" class="absolute inset-0 z-10" aria-label="<?php echo esc_attr(get_the_title()); ?>"></a>


<<<<<<< HEAD
                        <div class="w-full h-60 object-cover relative overflow-hidden">
                        <?php the_post_thumbnail('medium'); ?>

                    <div class="absolute bottom-0 left-0 z-20 pointer-events-none px-4 py-1 rounded-tr-sm
                        bg-(--cat-color)
                        sm:bg-beige
                        sm:group-hover:bg-purple
                        transition-all duration-300
=======
                    <div class="w-full h-60 relative overflow-hidden">
                        <?php the_post_thumbnail('large'); ?>

<<<<<<< HEAD
                        <div class="absolute bg-beige bottom-0 left-0 px-4 py-1 rounded-tr-md group-hover:bg-(--cat-color) duration-300 transition-all
=======
                            <div class="absolute bg-(--cat-color) text-beige sm:text-dark sm:bg-beige bottom-0 left-0 px-4 py-1 rounded-tr-md group-hover:bg-(--cat-color) duration-300 transition-all
>>>>>>> f6e93f27cf4a5d2c1fcdb4f42e703982c805ad54
>>>>>>> 1c3118f99e14a6223b39efe0fb3dcb45fb8f128c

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

<<<<<<< HEAD
                    </div>

                        </div>

=======
                                group-hover:before:shadow-[-3px_3px_0_0_var(--cat-color)]
                                before:transition-all before:duration-300
                            ">

                            <span class="text-sm uppercase font-semibold text-black group-hover:text-white transition-all duration-300">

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


>>>>>>> 1c3118f99e14a6223b39efe0fb3dcb45fb8f128c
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
    (function() {

        const boite = document.getElementById("filtre");

<<<<<<< HEAD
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
=======
        if (!boite) return;
>>>>>>> 1c3118f99e14a6223b39efe0fb3dcb45fb8f128c

        const bouton = document.getElementById("filtre-bouton");
        const valeur = document.getElementById("filtre-valeur");
        const fleche = document.getElementById("filtre-fleche");
        const liste = document.getElementById("filtre-liste");
        const options = document.querySelectorAll("#filtre-liste [data-valeur]");

        const boutons = document.querySelectorAll("[data-categorie-bouton]");
        const cartes = document.querySelectorAll("[data-categorie]");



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

<<<<<<< HEAD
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
=======
        document.addEventListener("click", function(e) {
            if (!boite.contains(e.target)) {
                fermer();
>>>>>>> 1c3118f99e14a6223b39efe0fb3dcb45fb8f128c
            }
        });
<<<<<<< HEAD

    }

    boutons.forEach(function (bouton) {
        bouton.addEventListener("click", function () {
            afficherCategorie(
                bouton.dataset.categorieBouton,
                bouton.textContent.trim()
            );
=======

        document.addEventListener("keydown", function(e) {
            if (e.key === "Escape") {
                fermer();
                bouton.focus();
            }
>>>>>>> 1c3118f99e14a6223b39efe0fb3dcb45fb8f128c
        });

<<<<<<< HEAD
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
=======
        function afficherCategorie(nom) {
>>>>>>> 1c3118f99e14a6223b39efe0fb3dcb45fb8f128c

            boutons.forEach(function(b) {
                b.setAttribute("aria-selected", b.dataset.categorieBouton === nom ? "true" : "false");
            });

            options.forEach(function(o) {
                const actif = o.dataset.valeur === nom;
                o.setAttribute("aria-selected", actif ? "true" : "false");

                if (actif) {
                    valeur.textContent = o.dataset.nom;
                }
            });

            cartes.forEach(function(carte) {
                const categories = carte.dataset.categorie.split(",");
                carte.hidden = !(nom === "toutes" || categories.includes(nom));
            });
        }

        boutons.forEach(function(b) {
            b.addEventListener("click", function() {
                afficherCategorie(b.dataset.categorieBouton);
            });
        });

        options.forEach(function(o) {
            o.addEventListener("click", function() {
                afficherCategorie(o.dataset.valeur);
                fermer();
            });
        });

        afficherCategorie("toutes");

    })();
</script>

<?php get_footer(); ?>