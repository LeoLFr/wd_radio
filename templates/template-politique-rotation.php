<?php

/*
Template Name: Politique rotation
*/

get_header();

// call pour récupérer les champs ACF de confidentialité
$politique_rotation = get_field("politique-rotation");
$title_politique_rotation = $politique_rotation["title-politique-rotation"] ?? "";
$description_politique_rotation = $politique_rotation["description-politique-rotation"] ?? "";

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
            <a href="<?php echo esc_url(home_url('/politique-de-rotation-musicale/')); ?>" class="group relative isolate inline-block rounded-sm font-semibold text-dark md:px-2 py-1 transition-colors duration-300 hover:text-white">
                <span class="absolute inset-0 z-[-1] origin-left scale-x-0 rounded-sm bg-orange-flash transition-transform duration-300 ease-out group-hover:scale-x-100"></span>
                Politique de rotation musicale
            </a>
        </div>
    </div>

    <h2 class="text-3xl md:text-4xl mb-6 md:mb-10 font-semibold">
        <?php the_title(); ?>
    </h2>

</section>

<section class="bg-beige container py-[3vw] relative z-10">

    <h2 class="mb-8 font-semibold text-2xl md:text-3xl">
        <?php echo esc_html($title_politique_rotation); ?>
    </h2>

    <div class="text-xl leading-relaxed
        [&_ul]:list-disc
        [&_ul]:pl-8
        [&_ol]:list-decimal
        [&_ol]:pl-8
        [&_li]:mb-2">
        <?php
        while (have_posts()) :
            the_post();
            the_content();
        endwhile;
        ?>
    </div>

</section>

<?php get_footer(); ?>