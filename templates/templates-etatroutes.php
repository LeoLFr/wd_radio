<?php

/*

Template Name: État des routes

*/


get_header();

?>

<section>

    <?php


    $args = [
        "post_type"      => "etatsdesroutes",
        "post_status"    => "publish",
        "posts_per_page" => 12,
        "order"          => "DESC",
        "orderby"        => "ID"
    ];


    $query = new WP_Query($args);

    if ($query->have_posts()) :

    ?>

        <div class="h-[15vh] bg-beige"></div>

        <div class="grid grid-cols-1 gap-12 lg:grid-cols-3 lg:gap-15 xl:grid-cols-4 pb-15 container bg-beige">

            <?php while ($query->have_posts()) : $query->the_post(); ?>

                <?php
                $lieux = get_field("lieux");
                ?>
                <?php


                $actu_image_rep = get_field("actu-image-rep");
                $actu_liste = get_field("actu-liste");

                // Récupération sécurisée de la première image
                $premiere_image = null;

                if (is_array($actu_image_rep) && !empty($actu_image_rep)) {
                    $premiere_image = $actu_image_rep[0]["actu-image"] ?? null;
                }

                // Couleur de la catégorie principale
                $cat_color = function_exists('wd_couleur_actu')
                    ? wd_couleur_actu($actu_liste)
                    : '#FFFBEF';

                ?>

                <article
                    style="--cat-color: <?php echo esc_attr($cat_color); ?>"
                    class="relative hover:bg-(--cat-color) duration-300 transition-all hover:text-white hover:cursor-pointer group rounded-md">

                    <!-- lien vide qui recouvre toute la carte (fermé tout de suite) -->
                    <a href="<?php the_permalink(); ?>" class="absolute inset-0 z-10" aria-label="<?php echo esc_attr(get_the_title()); ?>"></a>



                    <div class="w-full relative overflow-hidden rounded-md">
                        <?php the_post_thumbnail('large'); ?>
                        <div class="absolute bg-beige bottom-0 left-0 px-4 py-1 rounded-tr-md group-hover:bg-(--cat-color) duration-300 transition-all

                                after:content-['']
                                after:absolute
                                after:bottom-0
                                after:-right-3
                                after:w-3
                                after:h-3
                                after:rounded-bl-md
                                after:shadow-[-3px_3px_0_0_#FFFBEF]

                                group-hover:after:shadow-[-3px_3px_0_0_var(--cat-color)]
                                after:transition-all after:duration-300

                                before:content-['']
                                before:absolute
                                before:-top-3
                                before:left-0
                                before:w-3
                                before:h-3
                                before:rounded-bl-md
                                before:shadow-[-3px_3px_0_0_#FFFBEF]

                                group-hover:before:shadow-[-3px_3px_0_0_var(--cat-color)]
                                before:transition-all before:duration-300
                            ">
                            allo test allo
                        </div>

                    </div>

                    <div class="my-6 mx-3 justify-end">

                        <p class="text-2xl font-semibold md:whitespace-normal whitespace-nowrap mb-5 leading-tight">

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

<?php get_footer(); ?>