<?php

get_header();

?>

<section class="bg-beige">

    <div class="h-[15vh]"></div>

    <?php while (have_posts()) : the_post(); ?>

        <?php

            $actu_image_rep = get_field("actu-image-rep");
            $actu_liste = get_field("actu-liste");

            $premiere_image = $actu_image_rep[0]["actu-image"] ?? null;

            $cat_color = wd_couleur_actu($actu_liste);

            $image_url = "";

            if (is_array($premiere_image)) {
                $image_url = $premiere_image["url"] ?? "";
            } elseif (is_numeric($premiere_image)) {
                $image_url = wp_get_attachment_image_url($premiere_image, "large");
            } elseif ($premiere_image) {
                $image_url = $premiere_image;
            }

        ?>

        <article class="container pb-15" style="--cat-color: <?php echo esc_attr($cat_color); ?>">

            <span class="inline-block bg-(--cat-color) text-white px-4 py-1 rounded-full text-sm uppercase font-semibold mb-5">
                <?php
                    if (is_array($actu_liste)) {
                        echo esc_html(implode(", ", $actu_liste));
                    } else {
                        echo esc_html($actu_liste);
                    }
                ?>
            </span>

            <h1 class="text-5xl font-bold leading-tight mb-8 max-w-4xl">
                <?php the_title(); ?>
            </h1>

            <?php if ($image_url): ?>
                <img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr(get_the_title()); ?>" class="w-full max-h-[60vh] object-cover rounded-md mb-10">
            <?php endif; ?>

            <div class="lg:w-2/3 w-full text-neutral-600 mt-1">
                <?php the_content(); ?>
            </div>

        </article>

    <?php endwhile; ?>

</section>

<?php get_footer(); ?>