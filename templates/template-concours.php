<?php

/*
Template Name: Concours
*/

get_header();

// call pour récupérer les champs ACF de concours
$concours = get_field("concours");
$title_concours = $concours["title-concours"] ?? "";
$date_concours = $concours["date-concours"] ?? "";
$description_concours = $concours["description-concours"] ?? "";
$comment_participer = $concours["comment-participer"] ?? "";
$recompense_concours = $concours["recompense-concours"] ?? [];
$img_concours = $concours["img-concours"] ?? "";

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
            <a href="<?php echo esc_url(home_url('/concours/')); ?>" class="group relative isolate inline-block rounded-sm font-semibold text-dark md:px-2 py-1 transition-colors duration-300 hover:text-white">
                <span class="absolute inset-0 z-[-1] origin-left scale-x-0 rounded-sm bg-orange-flash transition-transform duration-300 ease-out group-hover:scale-x-100"></span>
                Concours
            </a>
        </div>
    </div>

    <h2 class="text-3xl md:text-4xl mb-6 md:mb-10 font-semibold">
        <?php the_title(); ?>
    </h2>


    <!-- section : prochain tirage -->

    <section class="bg-beige relative z-10">

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 lg:gap-16 items-center">

            <div class="flex flex-col gap-5">

                <span class="text-sm font-bold uppercase tracking-[0.2em] text-orange-flash">
                    Nouveau concours
                </span>
                <h2 class="font-semibold text-3xl md:text-4xl lg:text-5xl uppercase">
                    <?php echo esc_html($title_concours); ?>
                </h2>

                <?php if (!empty($description_concours)) : ?>

                    <p class="leading-relaxed text-base md:text-lg mt-2">
                        <?php echo esc_html($description_concours); ?>
                    </p>

                <?php endif; ?>


                <?php if (!empty($comment_participer)) : ?>

                    <h3 class="font-semibold uppercase tracking-wider text-sm mt-4">
                        Comment participer?
                    </h3>

                    <p class="leading-relaxed text-base md:text-lg">
                        <?php echo esc_html($comment_participer); ?>
                    </p>

                <?php endif; ?>

                <?php if (!empty($recompense_concours)) : ?>

                    <div class="mt-5">

                        <h3 class="font-semibold uppercase tracking-wider text-sm mb-4">
                            À gagner
                        </h3>

                        <div class="flex flex-col gap-3">

                            <?php foreach ($recompense_concours as $recompense) : ?>

                                <?php if (!empty($recompense["premiere-recompense-concours"])) : ?>

                                    <div class="flex items-center gap-4">
                                        <span class="w-9 h-9 rounded-full bg-orange-flash text-white font-bold flex items-center justify-center shrink-0">1</span>

                                        <p>
                                            <?php echo esc_html($recompense["premiere-recompense-concours"]); ?>
                                        </p>
                                    </div>

                                <?php endif; ?>

                                <?php if (!empty($recompense["deuxieme-recompense-concours"])) : ?>

                                    <div class="flex items-center gap-4">
                                        <span class="w-9 h-9 rounded-full bg-orange-flash text-white font-bold flex items-center justify-center shrink-0">2</span>

                                        <p>
                                            <?php echo esc_html($recompense["deuxieme-recompense-concours"]); ?>
                                        </p>
                                    </div>

                                <?php endif; ?>

                                <?php if (!empty($recompense["troisieme-recompense-concours"])) : ?>

                                    <div class="flex items-center gap-4">
                                        <span class="w-9 h-9 rounded-full bg-orange-flash text-white font-bold flex items-center justify-center shrink-0">3</span>

                                        <p>
                                            <?php echo esc_html($recompense["troisieme-recompense-concours"]); ?>
                                        </p>
                                    </div>

                                <?php endif; ?>

                            <?php endforeach; ?>

                        </div>

                    </div>

                <?php endif; ?>

            </div>

            <div class="relative">

                <?php if (!empty($img_concours)) : ?>

                    <div class="absolute -bottom-4 -right-4 w-full h-full bg-orange-flash rounded-md"></div>

                    <img src="<?php echo esc_url($img_concours["url"] ?? $img_concours); ?>" alt="" class="relative w-full h-[300px] md:h-[400px] lg:h-[450px] rounded-md object-cover">

                    <?php if (!empty($date_concours)) : ?>

                        <p class="absolute top-4 left-4 bg-purple-dark text-orange-light font-semibold px-4 py-2 rounded-full text-xl"><span>Le concours prend fin le</span>
                            <?php echo esc_html($date_concours); ?>
                        </p>

                    <?php endif; ?>

                <?php endif; ?>

            </div>

        </div>


    </section>


    <?php get_footer(); ?>