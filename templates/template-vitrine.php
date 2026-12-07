<?php

/*

Template Name: Vitrine locale

*/

get_header();

// call pour récupérer les champs ACF de la section anniversaire
$anniversaires = get_field("anniversaires");
$title_anniversaires = $anniversaires["title-anniversaires"] ?? "";
$desc_anniversaires = $anniversaires["description-anniversaires"] ?? "";
$image_anniversaires = $anniversaires["image-anniversaires"] ?? "";

// call pour récupérer les champs ACF de la section avis de décès
$deces = get_field("deces");
$title_deces = $deces["title-deces"] ?? "";
$desc_deces = $deces["description-deces"] ?? "";
$image_deces = $deces["image-deces"] ?? "";

// call pour récupérer les champs ACF de la section offres d'emploi
$emplois = get_field("emplois");
$title_emplois = $emplois["title-emplois"] ?? "";
$desc_emplois = $emplois["description-emplois"] ?? "";
$image_emplois = $emplois["image-emplois"] ?? "";

// call pour récupérer les champs ACF de la section petites annonces
$annonces = get_field("annonces");
$title_annonces = $annonces["title-annonces"] ?? "";
$desc_annonces = $annonces["description-annonces"] ?? "";
$image_annonces = $annonces["image-annonces"] ?? "";

?>

<!-- header -->

<?php if (has_post_thumbnail()) : ?>

    <section class="relative rounded-t-xl overflow-hidden">

        <?php
        the_post_thumbnail('full', [
            'class' => 'fixed top-0 left-0 w-full h-[30vh] object-cover object-[35%_65%] z-0',
            'alt'   => get_the_title()
        ]);
        ?>

        <div class="fixed inset-0 bg-black/30 pointer-events-none z-1 h-[30vh]"></div>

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

<?php endif; ?>

<?php get_footer(); ?>