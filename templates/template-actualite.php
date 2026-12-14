
<?php

/*
Template Name: Actualités
*/

get_header();

$args = [
    "post_type"      => "actualite",
    "post_status"    => "publish",
    "posts_per_page" => 12,
    "order"          => "DESC",
    "orderby"        => "ID"
];

$query = new WP_Query($args);


// ---------- Catégories dynamiques ----------

$categories_filtre = [];

foreach ($query->posts as $actu) {

    $termes = get_the_terms($actu->ID, 'categorie_article');

    if (!$termes || is_wp_error($termes)) {
        continue;
    }

    foreach ($termes as $terme) {

        $slug = $terme->slug;

        if (!isset($categories_filtre[$slug])) {
            $categories_filtre[$slug] = [
                "nom" => $terme->name,
                "nb"  => 0
            ];
        }

        $categories_filtre[$slug]["nb"]++;
    }
}

?>

<<<<<<< HEAD
    <!-- header -->
    =======
    <section class="relative">
        >>>>>>> dbe7a74b89df9fbd5f961c815b9252b054362097

<<<<<<< HEAD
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

            <div class="h-8 bg-beige"></div>

        <?php endif; ?>

        <section class="bg-beige relative z-10">
            <?php

            $args = [
                "post_type"      => "actualite",
                "post_status"    => "publish",
                "posts_per_page" => 12,
                "order"          => "DESC",
                "orderby"        => "ID"
            ];

            $query = new WP_Query($args);

            if ($query->have_posts()) :

            ?>
                <div class="container">
                    <div class="flex gap-2 mb-5 font-semibold">
                        <a href="<?php echo esc_url(home_url('/')); ?>" class="group relative isolate inline-block rounded-sm font-semibold text-dark transition-colors duration-300 hover:text-white">
                            <span class="absolute inset-0 z-[-1] origin-left scale-x-0 rounded-sm bg-orange-flash transition-transform duration-300 ease-out group-hover:scale-x-100"></span>
                            Accueil
                        </a>
                        <span>></span>
                        <span class="text-dark font-semibold relative">Actualités</span>
                    </div>


                    <div role="tablist" class="flex flex-wrap gap-2 md:gap-5 px-2 py-2 mb-5 rounded-md w-fit max-w-full bg-dark">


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

                <h2 class="text-4xl mb-10 font-semibold">
                    Nos actualités
                </h2>
                </div>

                <div class="grid grid-cols-1 gap-12 lg:grid-cols-3 lg:gap-15 xl:grid-cols-4 pb-15 container bg-beige relative">
=======
    <div class="h-[15vh] bg-beige"></div>

    <?php if ($query->have_posts()) : ?>

        <div class="container">

            <div class="flex gap-2 mb-5 font-semibold items-center">
                <a href="<?php echo esc_url(home_url('/')); ?>" class="group relative isolate inline-block rounded-sm font-semibold text-dark px-2 py-1 transition-colors duration-300 hover:text-white">
                    <span class="absolute inset-0 z-[-1] origin-left scale-x-0 rounded-sm bg-orange-flash transition-transform duration-300 ease-out group-hover:scale-x-100"></span>
                    Accueil
                </a>
                <span>></span>
                <span class="text-dark font-semibold relative">Actualités</span>
            </div>

            <h2 class="text-3xl md:text-4xl mb-6 md:mb-10 font-semibold">
                Nos actualités
            </h2>

            <?php if (!empty($categories_filtre)) : ?>

                <div class="mb-8 md:mb-10 grid grid-cols-4 lg:gap-15 md:gap-10 gap-8 w-full">

                    <div id="filtre" class="relative w-full">

                        <button
                            type="button"
                            id="filtre-bouton"
                            aria-haspopup="listbox"
                            aria-expanded="false"
                            aria-controls="filtre-liste"
                            class="flex w-full cursor-pointer items-center justify-between gap-4 rounded-md border-2 border-dark bg-beige px-4 py-3 text-left font-semibold text-dark transition-all duration-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-purple ">

                            <span class="flex min-w-0 items-baseline gap-2">
                                <div class="flex gap-2 items-baseline-last"><span class="text-sm uppercase opacity-60">Catégorie</span><span>|</span></div>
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
                            class="absolute left-0 right-0 top-full z-30 mt-3 max-h-72 overflow-y-auto rounded-md border-2 border-dark bg-beige p-1">

                            <li role="presentation">
                                <button
                                    type="button"
                                    role="option"
                                    data-valeur="tout"
                                    data-nom="Toutes"
                                    aria-selected="true"
                                    class="flex w-full cursor-pointer items-center justify-between gap-3 rounded-sm px-3 py-3 text-left font-semibold transition-colors duration-200 hover:bg-dark/10 aria-selected:bg-purple aria-selected:text-beige">
                                    <span>Toutes</span>
                                    <span class="text-sm opacity-60"><?php echo count($query->posts); ?></span>
                                </button>
                            </li>

                            <?php foreach ($categories_filtre as $slug => $cat) : ?>
                                <li role="presentation">
                                    <button
                                        type="button"
                                        role="option"
                                        data-valeur="<?php echo esc_attr($slug); ?>"
                                        data-nom="<?php echo esc_attr($cat["nom"]); ?>"
                                        aria-selected="false"
                                        class="flex w-full cursor-pointer items-center justify-between gap-3 rounded-sm px-3 py-3 text-left font-semibold transition-colors duration-200 hover:bg-dark/10 aria-selected:bg-purple aria-selected:text-beige">
                                        <span><?php echo esc_html($cat["nom"]); ?></span>
                                        <span class="text-sm opacity-60"><?php echo (int) $cat["nb"]; ?></span>
                                    </button>
                                </li>
                            <?php endforeach; ?>

                        </ul>

                    </div>
                </div>

            <?php endif; ?>

        </div>

        <div class="grid grid-cols-1 gap-8 pb-15 container bg-beige relative md:grid-cols-2 md:gap-10 lg:grid-cols-3 lg:gap-15 xl:grid-cols-4">
>>>>>>> c5fc97204e1a9ef79e93a1341882bb2623901535

                    <?php while ($query->have_posts()) : $query->the_post(); ?>

                        <?php

<<<<<<< HEAD
                // Images

                $actu_image_rep = get_field("actu-image-rep");
=======
                        $actu_image_rep = get_field("actu-image-rep");
                        $actu_liste = get_field("actu-liste");

<<<<<<< HEAD
                        // Récupération sécurisée de la première image
                        $premiere_image = null;
=======
                $actu_categories = wd_actu_categories($actu_liste);
                $actu_slugs = implode(" ", array_map("sanitize_title", $actu_categories));
>>>>>>> 27ffedbbe330b4366e244d6694914cb6b5efd65f

                $premiere_image = null;
>>>>>>> c5fc97204e1a9ef79e93a1341882bb2623901535

                        if (is_array($actu_image_rep) && !empty($actu_image_rep)) {
                            $premiere_image = $actu_image_rep[0]["actu-image"] ?? null;
                        }

<<<<<<< HEAD

                // Catégories de la taxonomie

                $termes = get_the_terms(get_the_ID(), 'categorie_article');

                $actu_categories = [];
                $actu_slugs = [];

                if ($termes && !is_wp_error($termes)) {

                    foreach ($termes as $terme) {

                        $actu_categories[] = $terme->name;
                        $actu_slugs[] = $terme->slug;

                    }

                }

                $actu_slugs = implode(" ", $actu_slugs);


                // Couleur personnalisée SCF

                $cat_color = get_field("actu-couleur");

                $cat_color = sanitize_hex_color($cat_color);

                if (!$cat_color) {
                    $cat_color = "#6B4EFF";
                }
=======
<<<<<<< HEAD
                        // Couleur de la catégorie principale
                        $cat_color = function_exists('wd_couleur_actu')
                            ? wd_couleur_actu($actu_liste)
                            : '#FFFBEF';
=======
                $cat_color = function_exists('wd_couleur_actu')
                    ? wd_couleur_actu($actu_liste)
                    : '#FFFBEF';
>>>>>>> c5fc97204e1a9ef79e93a1341882bb2623901535
>>>>>>> 27ffedbbe330b4366e244d6694914cb6b5efd65f

                        ?>

<<<<<<< HEAD
                        <article
                            style="--cat-color: <?php echo esc_attr($cat_color); ?>"
                            class="relative bg-(--cat-color) duration-300 transition-all text-beige hover:text-dark hover:bg-beige hover:cursor-pointer group hover:shadow-sm rounded-md">

                            <!-- lien vide qui recouvre toute la carte (fermé tout de suite) -->
                            <a href="<?php the_permalink(); ?>" class="absolute inset-0 z-10" aria-label="<?php echo esc_attr(get_the_title()); ?>"></a>
=======
                <article
                    data-categories="<?php echo esc_attr($actu_slugs); ?>"
                    style="--cat-color: <?php echo esc_attr($cat_color); ?>"
                    class="relative bg-(--cat-color) duration-300 transition-all text-beige hover:text-dark hover:bg-beige hover:cursor-pointer group hover:shadow-sm rounded-md"
                >

                    <a href="<?php the_permalink(); ?>" class="absolute inset-0 z-10" aria-label="<?php echo esc_attr(get_the_title()); ?>"></a>
>>>>>>> c5fc97204e1a9ef79e93a1341882bb2623901535

                            <?php if ($premiere_image) : ?>

<<<<<<< HEAD
                                <div class="w-full h-60 relative overflow-hidden">
=======
                        <div class="w-full h-52 md:h-60 relative overflow-hidden">
>>>>>>> c5fc97204e1a9ef79e93a1341882bb2623901535

                                    <div class="absolute bottom-0 left-0 px-4 py-1 rounded-tr-md bg-(--cat-color) group-hover:bg-beige duration-300 transition-all

                                after:content-['']
                                after:absolute
                                after:bottom-0
                                after:-right-3
                                after:w-3
                                after:h-3
                                after:rounded-bl-md

                                after:shadow-[-3px_3px_0_0_var(--cat-color)]
                                group-hover:after:shadow-[-3px_3px_0_0_#FFFBEF]
                                after:transition-all after:duration-300

                                before:content-['']
                                before:absolute
                                before:-top-3
                                before:left-0
                                before:w-3
                                before:h-3
                                before:rounded-bl-md

                                group-hover:before:shadow-[-3px_3px_0_0_#FFFBEF]
                                before:shadow-[-3px_3px_0_0_var(--cat-color)]
                                before:transition-all before:duration-300
                            ">

<<<<<<< HEAD
                                        <span class="text-sm uppercase font-semibold text-beige group-hover:text-dark transition-all duration-300">

                                            <?php

                                            if (is_array($actu_liste)) {
                                                echo esc_html(implode(", ", $actu_liste));
                                            } else {
                                                echo esc_html($actu_liste ?? "");
                                            }

                                            ?>

                                        </span>

                                    </div>

                                    <?php

                                    // Format ACF : Image Array
                                    if (is_array($premiere_image)) {

                                        $image_url = $premiere_image["url"] ?? "";
                                        $image_alt = $premiere_image["alt"] ?? get_the_title();

                                        if ($image_url) {

                                            echo '<img src="' . esc_url($image_url) . '" alt="' . esc_attr($image_alt) . '" class="h-full w-full object-cover rounded-t-md rounded-br-md">';
                                        }
                                    }

                                    // Format ACF : Image ID
                                    elseif (is_numeric($premiere_image)) {

                                        echo wp_get_attachment_image(
                                            $premiere_image,
                                            "large",
                                            false,
                                            [
                                                "class" => "h-full w-full object-cover rounded-t-md rounded-br-md"
                                            ]
                                        );
                                    }

                                    // Format ACF : Image URL
                                    elseif (is_string($premiere_image)) {

                                        echo '<img src="' . esc_url($premiere_image) . '" alt="' . esc_attr(get_the_title()) . '" class="h-full w-full object-cover rounded-t-md rounded-br-md">';
                                    }

                                    ?>

                                </div>

                            <?php endif; ?>

                            <div class="my-6 mx-3 justify-end">

                                <p class="text-2xl font-semibold md:whitespace-normal whitespace-nowrap mb-5 leading-tight">

                                    <?php the_title(); ?>

                                </p>

                                <p class="mb-7 opacity-80">

                                    <?php echo esc_html(wp_trim_words(get_the_excerpt(), 15, " [...]")); ?>

                                </p>
=======
                                <span class="text-sm uppercase font-semibold text-beige group-hover:text-dark transition-all duration-300">
                                    <?php echo esc_html(implode(", ", $actu_categories)); ?>
                                </span>
>>>>>>> c5fc97204e1a9ef79e93a1341882bb2623901535

                            </div>

                        </article>

<<<<<<< HEAD
                    <?php endwhile; ?>
=======
                            if (is_array($premiere_image)) {
>>>>>>> c5fc97204e1a9ef79e93a1341882bb2623901535

                    <?php wp_reset_postdata(); ?>

                </div>

            <?php endif; ?>

        </section>

<<<<<<< HEAD
        <?php get_footer(); ?>
=======
                            }

                            elseif (is_numeric($premiere_image)) {

                                echo wp_get_attachment_image(
                                    $premiere_image,
                                    "large",
                                    false,
                                    [
                                        "class" => "h-full w-full object-cover rounded-t-md rounded-br-md"
                                    ]
                                );

                            }

                            elseif (is_string($premiere_image)) {

                                echo '<img src="' . esc_url($premiere_image) . '" alt="' . esc_attr(get_the_title()) . '" class="h-full w-full object-cover rounded-t-md rounded-br-md">';

                            }

                            ?>

                        </div>

                    <?php endif; ?>

                    <div class="my-5 mx-3 justify-end md:my-6">

                        <p class="text-xl md:text-2xl font-semibold mb-4 md:mb-5 leading-tight">
                            <?php the_title(); ?>
                        </p>

                        <p class="mb-5 md:mb-7 opacity-80">
                            <?php echo esc_html(wp_trim_words(get_the_excerpt(), 15, " [...]")); ?>
                        </p>

                    </div>

                </article>

            <?php endwhile; ?>

            <?php wp_reset_postdata(); ?>

            <p id="actus-vide" hidden class="col-span-full py-10 text-center opacity-70">
                Aucune actualité dans cette catégorie pour le moment.
            </p>

        </div>

    <?php else : ?>

        <div class="container pb-15">
            <p class="opacity-70">Aucune actualité pour le moment.</p>
        </div>

    <?php endif; ?>

</section>


<script>
    (function() {

        const boite = document.getElementById("filtre");

        if (!boite) return;

        const bouton = document.getElementById("filtre-bouton");
        const valeur = document.getElementById("filtre-valeur");
        const fleche = document.getElementById("filtre-fleche");
        const liste = document.getElementById("filtre-liste");
        const options = liste.querySelectorAll("[data-valeur]");
        const cartes = document.querySelectorAll("[data-categories]");
        const messageVide = document.getElementById("actus-vide");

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
            if (liste.hidden) {
                ouvrir();
            } else {
                fermer();
            }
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

        function filtrer(choix) {

            let visibles = 0;

            cartes.forEach(function(carte) {

                const categories = carte.dataset.categories.split(" ");

                const afficher = choix === "tout" || categories.includes(choix);

                carte.hidden = !afficher;

                if (afficher) {
                    visibles++;
                }
            });

            messageVide.hidden = visibles !== 0;
        }

        options.forEach(function(option) {
            option.addEventListener("click", function() {

                options.forEach(function(o) {
                    o.setAttribute("aria-selected", o === option ? "true" : "false");
                });

                valeur.textContent = option.dataset.nom;
                filtrer(option.dataset.valeur);
                fermer();
            });
        });

    })();
</script>

<?php get_footer(); ?>
<<<<<<< HEAD
=======
>>>>>>> c5fc97204e1a9ef79e93a1341882bb2623901535
>>>>>>> 27ffedbbe330b4366e244d6694914cb6b5efd65f
