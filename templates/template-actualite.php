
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

                ?>

                <article class="">

                    <?php if ($premiere_image): ?>

                        <div class="w-full">

                            <?php

                                if (is_array($premiere_image)) {

                                    $image_url = $premiere_image["url"] ?? "";

                                    if ($image_url) {
                                        echo '<img src="' . esc_url($image_url) . '" alt="' . esc_attr($premiere_image["alt"] ?? get_the_title()) . '" class="w-full object-cover">';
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

                        <p class="mb-5 text-neutral-600">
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
