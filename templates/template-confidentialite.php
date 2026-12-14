
<?php

/*
Template Name: Confidentialité
*/

get_header();

// call pour récupérer les champs ACF de confidentialité
$confidentialite = get_field("confidentialite");
$title_confidentialite = $confidentialite["title-confidentialite"] ?? "";
$description_confidentialite = $confidentialite["description-confidentialite"] ?? "";

?>

<!-- header -->

<?php if (has_post_thumbnail()) : ?>

    <section class="relative rounded-t-xl overflow-hidden">

        <?php
        the_post_thumbnail('full', [
            'class' => 'absolute top-0 left-0 w-full h-[30vh] object-cover object-[35%_65%] z-0',
            'alt'   => get_the_title()
        ]);
        ?>

        <div class="absolute inset-0 bg-black/30 pointer-events-none z-1 h-[30vh]"></div>

        <div class="relative h-[30vh] z-2">

            <div class="absolute bottom-0 container">

                <div class="relative w-fit">

                    <div class="absolute top-0 bottom-0 left-[-100vw] right-0 bg-beige rounded-tr-xl after:content-[''] after:absolute after:bottom-0 after:-right-4 after:w-4 after:h-4 after:rounded-bl-xl after:shadow-[-4px_4px_0_0_#FFFBEF]"></div>

                    <div class="relative py-6 pr-6 lg:pr-12">

                        <h1 class="text-xl sm:text-3xl lg:text-5xl font-semibold uppercase">
                            <?php the_title(); ?>
                        </h1>

                    </div>
                </div>
            </div>
        </div>

    </section>

    <!-- section : confidentialité -->
    <section class="bg-beige container py-[3vw] relative z-10">


            <div class="flex gap-2 mb-5 font-semibold items-center">
                <a href="<?php echo esc_url(home_url('/')); ?>" class="group relative isolate inline-block rounded-sm font-semibold text-dark px-2 py-1 transition-colors duration-300 hover:text-white">
                    <span class="absolute inset-0 z-[-1] origin-left scale-x-0 rounded-sm bg-orange-flash transition-transform duration-300 ease-out group-hover:scale-x-100"></span>
                    Accueil
                </a>
                <span>></span>
                <span class="text-dark font-semibold relative">Confidentialité</span>
            </div>

    <h2 class="mb-8 font-semibold text-2xl md:text-3xl"><?php echo esc_html($title_confidentialite); ?></h2>

    <?php if (!empty($description_confidentialite)) : ?>
        <div class="text-xl leading-relaxed space-y-4">
            <?php echo wpautop($description_confidentialite); ?>
        </div>
    <?php endif; ?>

</section>

<?php endif; ?>

<?php get_footer(); ?>