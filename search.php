
<?php get_header(); ?>

<section class="container pt-40 pb-20">

    <h1 class="text-3xl md:text-4xl mb-5 font-semibold">
        Résultats de recherche
    </h1>

    <p class="text-dark/50 mb-12">
        <?php echo esc_html($wp_query->found_posts); ?> résultat(s) pour
        "<?php echo esc_html(get_search_query()); ?>"
    </p>

    <?php if (have_posts()) : ?>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">

            <?php while (have_posts()) : the_post(); ?>

                <article class="bg-purple rounded-md text-beige overflow-hidden">

                    <a href="<?php the_permalink(); ?>">

                        <?php if (has_post_thumbnail()) : ?>

                            <?php the_post_thumbnail('large', [
                                'class' => 'w-full h-25 object-cover mb-5'
                            ]); ?>

                        <?php else : ?>

                            <div class="w-full h-30 bg-beige border-2 border-purple rounded-t-md mb-5"></div>

                        <?php endif; ?>

                        <div class="px-5 pb-5">

                            <p class="text-sm uppercase opacity-50 mb-2">

                                <?php
                                $type = get_post_type();

                                $types = [
                                    'page'           => 'Page',
                                    'post'           => 'Article',
                                    'emission'       => 'Émission',
                                    'actualite'      => 'Actualité',
                                    'vitrinelocale'  => 'Vitrine locale',
                                    'etatsdesroutes' => 'État des routes',
                                ];

                                echo esc_html($types[$type] ?? ucfirst($type));
                                ?>

                            </p>

                            <h2 class="text-2xl font-semibold uppercase">
                                <?php the_title(); ?>
                            </h2>

                            <p class="mt-2 text-sm">
                                En détails
                            </p>

                        </div>

                    </a>

                </article>

            <?php endwhile; ?>

        </div>

        <div class="flex justify-between mt-12">

            <?php previous_posts_link('← Précédent'); ?>

            <?php next_posts_link('Suivant →'); ?>

        </div>

    <?php else : ?>

        <p class="text-xl">
            Aucun résultat pour "<?php echo esc_html(get_search_query()); ?>"
        </p>

    <?php endif; ?>

</section>

<?php get_footer(); ?>
