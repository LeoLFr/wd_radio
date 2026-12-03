<?php

/*
Template Name: Actualités
*/

get_header();

?>

<section class="">

<?php

    $args = [
        "post_type" => "post",
        "post_status" => "publish",
        "posts_per_page" => 12,
        "category_name" => "Actualités",
        "order" => "DESC",
        "orderby" => "ID"
    ];

    $query = new WP_Query($args);

    if ($query->have_posts()): ?>

        <div class="h-[15vh] bg-beige"></div>


        <div class="grid grid-cols-1 gap-12 lg:grid-cols-3 lg:gap-15 xl:grid-cols-4 pb-15 container bg-beige">


            <?php while ($query->have_posts()) : $query->the_post(); ?>

                <?php

                    $actu_image_rep = get_field("actu-image-rep");
                    $actu_liste = get_field("actu-liste");

                    $premiere_image = $actu_image_rep[0]["actu-image"] ?? null;

                    // Couleur de la catégorie principale (voir functions.php)
                    $cat_color = wd_couleur_actu($actu_liste);

                ?>

                <article style="--cat-color: <?php echo esc_attr($cat_color); ?>" class="hover:bg-(--cat-color) duration-300 transition-all hover:text-white hover:cursor-pointer group rounded-md">



                    <?php if ($premiere_image): ?>

                        <div class="w-full h-60 relative overflow-hidden">

                            <div class="absolute bg-beige bottom-0 left-0 px-4 py-1 rounded-tr-md group-hover:bg-(--cat-color) duration-300 transition-all                             after:content-['']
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
                            before:transition-all before:duration-300">
                            <span class="text-sm uppercase font-semibold">
                                <?php
                                    if (is_array($actu_liste)) {
                                        echo esc_html(implode(", ", $actu_liste));
                                    } else {
                                        echo esc_html($actu_liste);
                                    }
                                ?>
                            </span>
                            </div>

                            <!-- <div class="absolute top-5 left-5 px-3 py-1 bg-beige rounded-full group-hover:bg-purple duration-300 transition-all">
                                <span class="uppercase text-sm font-semibold text-black group-hover:text-beige duration-300 transition-all">Catégorie</span>
                            </div> -->

                            <?php

                                if (is_array($premiere_image)) {

                                    $image_url = $premiere_image["url"] ?? "";

                                    if ($image_url) {
                                        echo '<img src="' . esc_url($image_url) . '" alt="' . esc_attr($premiere_image["alt"] ?? get_the_title()) . '"class="h-full w-full object-cover rounded-t-md rounded-br-md">';
                                    }

                                }

                                elseif (is_numeric($premiere_image)) {

                                    echo wp_get_attachment_image(
                                        $premiere_image,
                                        "large",
                                        false,
                                        ["class" => "w-full object-cover rounded-2xl"]
                                    );

                                }

                                else {

                                    echo '<img src="' . esc_url($premiere_image) . '" alt="' . esc_attr(get_the_title()) . '" class="w-full object-cover rounded-2xl">';

                                }

                            ?>

                        </div>

                    <?php endif; ?>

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