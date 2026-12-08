<?php

get_header();

?>

<section class="bg-beige min-h-screen">

    <div class="h-[15vh]"></div>

    <div class="container">
        <a href="<?php echo esc_url(home_url('etatsdesroutes')); ?>" class="group relative isolate inline-block rounded-sm px-2 py-1 mb-10 text-xl font-semibold text-thv01-text transition-colors duration-300 hover:text-white"><span class="absolute inset-0 z-[-1] origin-left scale-x-0 rounded-sm bg-orange-500 transition-transform duration-300 ease-out group-hover:scale-x-100"></span>Retour aux alertes d'état des routes</a>

        <?php while (have_posts()) : the_post(); ?>
            <?php
            $lieux = get_field("lieux");
            ?>


            <article class="w-full pb-15">

                <span class="inline-block bg-(--color-orange-flash) text-white px-4 py-1 rounded-full text-sm uppercase font-semibold mb-5">
                    <p><?php echo esc_html(implode(', ', $lieux)); ?></p>
                </span>

                <h1 class="text-5xl font-bold leading-tight mb-8 max-w-4xl">
                    <?php the_title(); ?>
                </h1>

                <?php if (has_post_thumbnail()) : ?>

                    <?php the_post_thumbnail('full', [
                        'class' => 'w-full max-h-[60vh] object-cover rounded-md mb-10',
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