
<?php

get_header();

?>

<section class="bg-beige min-h-screen">

    <div class="h-[15vh]"></div>

    <div class="container">

        <?php while (have_posts()) : the_post(); ?>

            <article class="w-full">

                <h1 class="text-5xl font-bold leading-tight mb-8 max-w-4xl">
                    <?php the_title(); ?>
                </h1>

                <?php if (has_post_thumbnail()) : ?>

                    <?php the_post_thumbnail('full', [
                        'class' => 'w-full max-h-[60vh] object-cover rounded-md mb-10',
                        'alt' => get_the_title()
                    ]); ?>

                <?php endif; ?>

                <div class="lg:w-2/3 w-full text-neutral-600 mt-1">
                    <?php the_content(); ?>
                </div>

            </article>

        <?php endwhile; ?>

    </div>

</section>

<?php get_footer(); ?>
