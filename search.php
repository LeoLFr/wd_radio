
<?php get_header(); ?>

<section class="container pt-40 pb-20">

    <!-- TITRE -->

    <div class="mb-16">

        <p class="text-sm uppercase opacity-50 mb-4">
            Recherche
        </p>

        <h1 class="text-5xl md:text-7xl font-semibold uppercase text-dark">
            Résultats
        </h1>

        <p class="mt-6 text-lg text-dark/60">
            <?php
            global $wp_query;
            echo esc_html($wp_query->found_posts);
            ?>
            résultat(s) pour
            <span class="font-semibold text-dark">
                "<?php echo esc_html(get_search_query()); ?>"
            </span>
        </p>

    </div>


    <!-- RÉSULTATS -->

    <?php if (have_posts()) : ?>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

            <?php while (have_posts()) : the_post(); ?>

                <article class="group bg-dark rounded-lg overflow-hidden flex flex-col">

                    <!-- IMAGE -->

                    <a href="<?php the_permalink(); ?>" class="block overflow-hidden aspect-[4/3]">

                        <?php if (has_post_thumbnail()) : ?>

                            <?php the_post_thumbnail('large', [
                                'class' => 'w-full h-full object-cover transition-transform duration-500 group-hover:scale-105'
                            ]); ?>

                        <?php else : ?>

                            <div class="w-full h-full bg-purple flex items-center justify-center">
                                <span class="text-beige text-sm uppercase opacity-60">
                                    Aucune image
                                </span>
                            </div>

                        <?php endif; ?>

                    </a>


                    <!-- CONTENU -->

                    <div class="p-6 flex flex-col flex-1">

                        <p class="text-xs uppercase text-beige/50 mb-4">
                            <?php echo esc_html(get_post_type()); ?>
                        </p>

                        <h2 class="text-2xl md:text-3xl uppercase font-semibold text-beige mb-4">
                            <?php the_title(); ?>
                        </h2>

                        <?php if (has_excerpt()) : ?>

                            <p class="text-sm text-beige/60 mb-8">
                                <?php echo esc_html(get_the_excerpt()); ?>
                            </p>

                        <?php endif; ?>

                        <a
                            href="<?php the_permalink(); ?>"
                            class="mt-auto inline-flex items-center gap-3 text-beige uppercase text-sm font-semibold transition-colors hover:text-purple"
                        >
                            En détails
                            <span>↗</span>
                        </a>

                    </div>

                </article>

            <?php endwhile; ?>

        </div>


        <!-- PAGINATION -->

        <div class="mt-16 flex justify-between items-center text-dark">

            <div>
                <?php
                previous_posts_link('← Précédent');
                ?>
            </div>

            <div>
                <?php
                next_posts_link('Suivant →');
                ?>
            </div>

        </div>


    <?php else : ?>


        <!-- AUCUN RÉSULTAT -->

        <div class="py-20 border-t border-dark/20">

            <h2 class="text-3xl md:text-5xl uppercase font-semibold text-dark mb-6">
                Aucun résultat
            </h2>

            <p class="text-dark/60 text-lg mb-10">
                Nous n'avons trouvé aucun contenu correspondant à votre recherche.
            </p>

            <a
                href="<?php echo esc_url(home_url('/')); ?>"
                class="inline-flex bg-dark text-beige px-6 py-4 rounded-lg uppercase text-sm font-semibold hover:bg-purple transition-colors"
            >
                Retour à l'accueil
            </a>

        </div>


    <?php endif; ?>

</section>

<?php get_footer(); ?>
