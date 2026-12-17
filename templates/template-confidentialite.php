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

<div class="h-[15vh] bg-beige"></div>
<section class="bg-beige container relative z-10">

    <div class="flex mb-5 font-semibold md:items-center md:flex-row flex-col">
        <div>
            <a href="<?php echo esc_url(home_url('/')); ?>" class="group relative isolate inline-block rounded-sm font-semibold text-dark md:px-2 py-1 transition-colors duration-300 hover:text-white">
                <span class="absolute inset-0 z-[-1] origin-left scale-x-0 rounded-sm bg-orange-flash transition-transform duration-300 ease-out group-hover:scale-x-100"></span>
                Accueil
            </a>
            <span class="md:ml-1">></span>
        </div>

        <div>
            <a href="<?php echo esc_url(home_url('/confidentialite/')); ?>" class="group relative isolate inline-block rounded-sm font-semibold text-dark md:px-2 py-1 transition-colors duration-300 hover:text-white">
                <span class="absolute inset-0 z-[-1] origin-left scale-x-0 rounded-sm bg-orange-flash transition-transform duration-300 ease-out group-hover:scale-x-100"></span>
                Confidentialité
            </a>
        </div>
    </div>

    <h2 class="text-3xl md:text-4xl mb-6 md:mb-10 font-semibold">
        <?php the_title(); ?>
    </h2>

</section>

<!-- section : confidentialité -->
<section class="bg-beige container py-[3vw] relative z-10">


    <h2 class="mb-8 font-semibold text-2xl md:text-3xl"><?php echo esc_html($title_confidentialite); ?></h2>

    <?php if (!empty($description_confidentialite)) : ?>
        <div class="text-xl leading-relaxed space-y-4">
            <?php echo wpautop($description_confidentialite); ?>
        </div>
    <?php endif; ?>

</section>

<?php get_footer(); ?>