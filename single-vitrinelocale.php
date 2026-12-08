<?php

get_header();

?>

<section class="bg-beige min-h-screen">

    <div class="h-[15vh]"></div>

    <div class="container">

        <?php while (have_posts()) : the_post(); ?>
            <?php
            $categorie = get_field("vitrine-liste");
            ?>


            <article class="w-full pb-15">

                <span class="inline-block bg-purple text-white px-4 py-1 rounded-full text-sm uppercase font-semibold mb-5">
                    <p><?php echo esc_html(implode(', ', $categorie)); ?></p>
                </span>

                <h1 class="text-5xl font-bold leading-tight mb-8 max-w-4xl">
                    <?php the_title(); ?>
                </h1>

                <?php if (has_post_thumbnail()) : ?>

                    <?php the_post_thumbnail('full', [
                        'class' => 'w-full object-cover max-h-[60vh] rounded-md mb-10 object-[90%_20%]',
                        'alt' => get_the_title()
                    ]); ?>

                <?php endif; ?>

                <div class="lg:w-3/4 w-full text-neutral-600 mt-1">
                    <?php the_content(); ?>
                </div>

            </article>

        <?php endwhile; ?>

    </div>

</section>

<?php get_footer(); ?>