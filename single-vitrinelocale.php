<?php

get_header();

?>

<section class="bg-beige min-h-screen">

    <div class="h-[15vh]"></div>

    <div class="container">

    <a href="<?php echo esc_url(get_permalink(get_page_by_path('vitrinelocale'))); ?>" class="group relative isolate inline-block rounded-sm px-2 py-1 mb-5 text-xl font-semibold text-thv01-text transition-colors duration-300 hover:text-white"><span class="absolute inset-0 z-[-1] origin-left scale-x-0 rounded-sm bg-orange-500 transition-transform duration-300 ease-out group-hover:scale-x-100"></span>Retour à la vitrine locale</a>


        <?php while (have_posts()) : the_post(); ?>
            <?php
            $categorie = get_field("vitrine-liste");
            ?>

            <article class="w-full pb-16">

                <span class="inline-block bg-purple text-white px-4 py-1 rounded-full text-sm uppercase font-semibold mb-5">
                    <?php echo esc_html(implode(', ', $categorie)); ?>
                </span>

                <h1 class="text-5xl font-bold leading-tight mb-8 max-w-4xl">
                    <?php the_title(); ?>
                </h1>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12 items-start">

                    <?php if (has_post_thumbnail()) : ?>

                        <?php the_post_thumbnail('full', [
                            'class' => 'w-full object-cover max-h-[60vh] rounded-md object-[90%_20%] lg:sticky lg:top-8',
                            'alt' => get_the_title()
                        ]); ?>

                    <?php endif; ?>

                    <div class="w-full text-neutral-600">
                        <?php the_content(); ?>
                    </div>

                </div>

            </article>

        <?php endwhile; ?>

    </div>

</section>

<?php get_footer(); ?>