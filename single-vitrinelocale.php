<?php

get_header();

?>

<section class="bg-beige min-h-screen">

    <div class="h-[15vh]"></div>

    <div class="container">

        <div class="flex mb-5 font-semibold md:items-center md:flex-row flex-col">
            <div>
                <a href="<?php echo esc_url(home_url('/')); ?>" class="group relative isolate inline-block rounded-sm font-semibold text-dark md:px-2 py-1 transition-colors duration-300 hover:text-white">
                    <span class="absolute inset-0 z-[-1] origin-left scale-x-0 rounded-sm bg-orange-flash transition-transform duration-300 ease-out group-hover:scale-x-100"></span>
                    Accueil
                </a>
                <span class="md:ml-1">></span>
            </div>

            <div>
                <a href="<?php echo esc_url(home_url('/vitrinelocale/')); ?>" class="group relative isolate inline-block rounded-sm font-semibold text-dark md:px-2 py-1 transition-colors duration-300 hover:text-white">
                    <span class="absolute inset-0 z-[-1] origin-left scale-x-0 rounded-sm bg-orange-flash transition-transform duration-300 ease-out group-hover:scale-x-100"></span>
                    Vitrine locale
                </a>
                <span class="md:ml-1">></span>
            </div>

            <span class="text-dark font-semibold relative ">
                <span class="md:px-2 py-1"><?php echo esc_html(wp_trim_words(get_the_title(), 3, '...')); ?></span>

            </span>
        </div>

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

                <div class="flex flex-col gap-8">

                    <?php if (has_post_thumbnail()) : ?>

                        <?php the_post_thumbnail('full', [
                            'class' => 'w-full max-h-[60vh] object-cover object-center rounded-md',
                            'alt' => get_the_title()
                        ]); ?>

                    <?php endif; ?>

                    <div class="w-full text-neutral-600 space-y-4 sm:text-xl leading-relaxed">
                        <?php the_content(); ?>
                    </div>

                </div>

            </article>

        <?php endwhile; ?>

    </div>

</section>

<?php get_footer(); ?>