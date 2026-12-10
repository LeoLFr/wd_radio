<?php

/*

Template Name: État des routes

*/


get_header();

?>

<div class="h-[15vh]"></div>

<div class="container">
        <div class="flex gap-2 mb-5 font-semibold items-center">
            <a href="<?php echo esc_url(home_url('/')); ?>" class="group relative isolate inline-block rounded-sm font-semibold text-dark  px-2 py-1 transition-colors duration-300 hover:text-white">
                <span class="absolute inset-0 z-[-1] origin-left scale-x-0 rounded-sm bg-orange-flash transition-transform duration-300 ease-out group-hover:scale-x-100"></span>
                Accueil
            </a>
            <span>></span>
            <span class="text-dark font-semibold relative">États des routes</span>
        </div>
</div>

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


        <div class="grid grid-cols-1 gap-12 lg:grid-cols-2 lg:gap-15 xl:grid-cols-3 pb-15 container bg-beige">

            <?php while ($query->have_posts()) : $query->the_post(); ?>

                <?php
                $lieux = get_field("lieux");
                $categories = get_field("categories");
                ?>

                <?php
                // Couleur de la catégorie principale
                $cat_color = function_exists('wd_couleur_actu')
                    ? wd_couleur_actu($actu_liste)
                    : '#FFFBEF';
                ?>

                <article
                    style="--cat-color: <?php echo esc_attr($cat_color); ?>"
                    class="relative hover:bg-(--color-orange-flash) duration-300 transition-all hover:text-white hover:cursor-pointer group rounded-md">


                    <!-- lien vide qui recouvre toute la carte (fermé tout de suite) -->
                    <a href="<?php the_permalink(); ?>" class="absolute inset-0 z-10" aria-label="<?php echo esc_attr(get_the_title()); ?>"></a>



                    <div class="w-full relative h-90 overflow-hidden rounded-md">
                        <?php the_post_thumbnail('large', [
                            'class' => 'w-full h-full object-cover'
                        ]); ?>
                        <div class="absolute bg-beige bottom-0 left-0 px-4 py-1 rounded-tr-md group-hover:bg-(--color-orange-flash) duration-300 transition-all

                                after:content-['']
                                after:absolute
                                after:bottom-0
                                after:-right-3
                                after:w-3
                                after:h-3
                                after:rounded-bl-md
                                after:shadow-[-3px_3px_0_0_#FFFBEF]

                                group-hover:after:shadow-[-3px_3px_0_0_var(--color-orange-flash)]
                                after:transition-all after:duration-300

                                before:content-['']
                                before:absolute
                                before:-top-3
                                before:left-0
                                before:w-3
                                before:h-3
                                before:rounded-bl-md
                                before:shadow-[-3px_3px_0_0_#FFFBEF]

                                group-hover:before:shadow-[-3px_3px_0_0_var(--color-orange-flash)]
                                before:transition-all before:duration-300
                            ">
                            <span class="text-sm uppercase font-semibold text-black group-hover:text-white transition-all duration-300"><?php echo esc_html(implode(', ', $categories)); ?></span>

                        </div>

                    </div>

                    <div class=" my-6 mx-3 justify-end">
                        <p class="text-sm font-semibold mt-1"><?php echo esc_html(implode(', ', $lieux)); ?></p>
                        <p class="text-2xl font-semibold md:whitespace-normal whitespace-nowrap mb-5 mt-2 leading-tight">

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