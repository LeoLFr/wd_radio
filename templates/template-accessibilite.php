<?php

/*
Template Name: Accessibilité
*/

get_header();

// call pour récupérer les champs ACF de confidentialité
$accessibilite = get_field("accessibilite");
$title_accessibilite = $accessibilite["title-accessibilite"] ?? "";
$description_accessibilite = $accessibilite["description-accessibilite"] ?? "";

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
            <a href="<?php echo esc_url(home_url('/accessibilite/')); ?>" class="group relative isolate inline-block rounded-sm font-semibold text-dark md:px-2 py-1 transition-colors duration-300 hover:text-white">
                <span class="absolute inset-0 z-[-1] origin-left scale-x-0 rounded-sm bg-orange-flash transition-transform duration-300 ease-out group-hover:scale-x-100"></span>
                Accessibilité
            </a>
        </div>
    </div>

    <h2 class="text-3xl md:text-4xl mb-6 md:mb-10 font-semibold">
        <?php the_title(); ?>
    </h2>

</section>

<!-- section : confidentialité -->
<section class="bg-beige container py-[3vw] relative z-10">


    <h2 class="mb-8 font-semibold text-2xl md:text-3xl"><?php echo esc_html($title_accessibilite); ?></h2>

    <?php if (!empty($description_accessibilite)) : ?>
        <div class="text-xl leading-relaxed space-y-4">
            <?php echo wpautop($description_accessibilite); ?>
        </div>
    <?php endif; ?>

</section>

<?php get_footer(); ?>