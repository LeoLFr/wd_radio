<?php

/*
Template Name: Radio Bingo
*/

get_header();

// call pour récupérer les champs ACF du prochain tirage
$prochaintirage = get_field("prochain-tirage");
$title_tirage = $prochaintirage["title-tirage"] ?? "";
$date_tirage = $prochaintirage["date-tirage"] ?? "";
$desc_tirage = $prochaintirage["description-tirage"] ?? "";
$recompense_tirage = $prochaintirage["recompense-tirage"] ?? [];
$img_tirage = $prochaintirage["img-tirage"] ?? "";

// call pour récupérer les champs ACF des commerces
$commercebingo = get_field("commerce-bingo");
$title_commerce = $commercebingo["title-commerce"] ?? "";
$nom_commerce = $commercebingo["nom-commerce"] ?? [];
$site_commerce = $commercebingo["site-commerce"] ?? "";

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

                        <h1 class="text-4xl lg:text-5xl font-semibold uppercase">
                            <?php the_title(); ?>
                        </h1>

                    </div>
                </div>
            </div>
        </div>

    </section>

    <!-- section : prochain tirage -->

    <section class="bg-beige relative z-10">

        <div class="container pb-12">

            <div class="flex gap-2 mb-5 pt-2 lg:pt-0 font-semibold items-center">

                <a href="<?php echo esc_url(home_url('/')); ?>" class="group relative isolate inline-block rounded-sm font-semibold text-dark px-2 py-1 transition-colors duration-300 hover:text-white">

                    <span class="absolute inset-0 z-[-1] origin-left scale-x-0 rounded-sm bg-orange-flash transition-transform duration-300 ease-out group-hover:scale-x-100"></span>
                    Accueil
                </a>

                <span>></span>

                <span class="text-dark font-semibold relative">Radio Bingo</span>

            </div>

        </div>

        <div class="container grid grid-cols-1 md:grid-cols-2 gap-10 lg:gap-16 items-center">

            <div class="flex flex-col gap-5">

                <span class="text-sm font-bold uppercase tracking-[0.2em] text-orange-flash">
                    Prochain tirage
                </span>

                <h2 class="font-semibold text-3xl md:text-4xl lg:text-5xl uppercase">
                    <?php echo esc_html($title_tirage); ?>
                </h2>

                <?php if (!empty($desc_tirage)) : ?>

                    <p class="leading-relaxed text-base md:text-lg mt-2">
                        <?php echo esc_html($desc_tirage); ?>
                    </p>

                <?php endif; ?>

                <?php if (!empty($recompense_tirage)) : ?>

                    <div class="mt-5">

                        <h3 class="font-semibold uppercase tracking-wider text-sm mb-4">
                            À gagner
                        </h3>

                        <div class="flex flex-col gap-4">

                            <?php foreach ($recompense_tirage as $recompense) : ?>

                                <?php if (!empty($recompense["premiere-recompense"])) : ?>

                                    <div class="flex items-center gap-4">
                                        <span class="w-9 h-9 rounded-full bg-orange-flash text-white font-bold flex items-center justify-center shrink-0">1</span>

                                        <p class="font-medium">
                                            <?php echo esc_html($recompense["premiere-recompense"]); ?>
                                        </p>
                                    </div>

                                <?php endif; ?>

                                <?php if (!empty($recompense["deuxieme-recompense"])) : ?>

                                    <div class="flex items-center gap-4">
                                        <span class="w-9 h-9 rounded-full bg-orange-flash text-white font-bold flex items-center justify-center shrink-0">2</span>

                                        <p class="font-medium">
                                            <?php echo esc_html($recompense["deuxieme-recompense"]); ?>
                                        </p>
                                    </div>

                                <?php endif; ?>

                                <?php if (!empty($recompense["troisieme-recompense"])) : ?>

                                    <div class="flex items-center gap-4">
                                        <span class="w-9 h-9 rounded-full bg-orange-flash text-white font-bold flex items-center justify-center shrink-0">3</span>

                                        <p class="font-medium">
                                            <?php echo esc_html($recompense["troisieme-recompense"]); ?>
                                        </p>
                                    </div>

                                <?php endif; ?>

                            <?php endforeach; ?>

                        </div>

                    </div>

                <?php endif; ?>

            </div>

            <div class="relative">

                <?php if (!empty($img_tirage)) : ?>

                    <div class="absolute -bottom-4 -right-4 w-full h-full bg-orange-flash rounded-md"></div>

                    <img src="<?php echo esc_url($img_tirage["url"] ?? $img_tirage); ?>" alt="" class="relative w-full h-[300px] md:h-[400px] lg:h-[450px] rounded-md object-cover">

                    <?php if (!empty($date_tirage)) : ?>

                        <p class="absolute top-4 left-4 bg-purple-dark text-orange-light font-semibold px-4 py-2 rounded-full text-xl">
                            <?php echo esc_html($date_tirage); ?>
                        </p>

                    <?php endif; ?>

                <?php endif; ?>

            </div>

        </div>

    </section>

<?php endif; ?>


<!-- section : commerces qui vendent le bingo -->

<?php

$couleurs = [
    ["couleur" => "var(--OrangeLight)", "texte" => "var(--Beige)"],
    ["couleur" => "var(--Purple)", "texte" => "var(--Beige)"],
    ["couleur" => "var(--OrangeFlash)", "texte" => "var(--Beige)"],
];

$position = 0;

?>

<?php if (!empty($nom_commerce)) : ?>

    <section class="bg-beige container py-[3vw] relative z-10">

        <h2 class="mb-8 font-semibold text-2xl md:text-3xl">
            <?php echo esc_html($title_commerce); ?>
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10 lg:gap-14">

            <?php foreach ($nom_commerce as $index => $commerce) : ?>

                <?php

                $nom = $commerce["nom-commerce"] ?? "";
                $site = $commerce["site-commerce"] ?? "";

                if (empty($nom)) continue;

                $couleur = $couleurs[$position % count($couleurs)];
                $position++;

                ?>

                    <a href="<?php echo esc_url($site); ?>" target="_blank" rel="noopener noreferrer" style="--slot-color: <?php echo esc_attr($couleur["couleur"]); ?>; --slot-text: <?php echo esc_attr($couleur["texte"]); ?>;" class="group relative flex flex-col gap-6 border-2 border-(--slot-color) rounded-xl rounded-tl-none border-b-4 border-r-4 p-6 transition-all duration-300 bg-(--slot-color) text-(--slot-text) sm:bg-transparent sm:text-dark sm:hover:bg-(--slot-color) sm:hover:text-beige">

                <a href="<?php echo esc_url($site); ?>" target="_blank" rel="noopener noreferrer" style="--slot-color: <?php echo esc_attr($couleur["couleur"]); ?>; --slot-text: <?php echo esc_attr($couleur["texte"]); ?>;" class="group relative flex flex-col gap-6 border-2 border-(--slot-color) rounded-xl rounded-tl-none border-b-4 border-r-4 p-6 transition-all duration-300 bg-(--slot-color) text-(--slot-text) sm:bg-transparent sm:text-dark sm:hover:bg-(--slot-color) sm:hover:text-(--slot-text)">

                    <div class="flex-1">

                        <h3 class="text-2xl font-semibold">
                            <?php echo esc_html($nom); ?>
                        </h3>

                        <p class="text-sm mt-2 opacity-80">
                            Visiter le site Web
                            <span aria-hidden="true">↗</span>
                        </p>

                    </div>

                </a>

                </a>

            <?php endforeach; ?>

        </div>

    </section>

<?php endif; ?>

<?php get_footer(); ?>