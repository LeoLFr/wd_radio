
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

    <section class="bg-beige relative z-10">

        <div class="container pb-12">

            <a href="<?php echo esc_url(home_url('/')); ?>" class="group relative isolate inline-block rounded-sm px-2 py-1 mb-10 text-xl font-semibold text-thv01-text transition-colors duration-300 hover:text-white"><span class="absolute inset-0 z-[-1] origin-left scale-x-0 rounded-sm bg-orange-flash transition-transform duration-300 ease-out group-hover:scale-x-100"></span>Retour à l'accueil</a>

        </div>

        <div class="container grid grid-cols-1 md:grid-cols-2 gap-10 items-start">

            <div class="flex flex-col gap-4">

                <h2 class="mb-8 font-semibold text-2xl md:text-3xl">
                    <?php echo esc_html($title_tirage); ?>
                </h2>

                <?php if (!empty($date_tirage)) : ?>

                    <p><?php echo esc_html($date_tirage); ?></p>

                <?php endif; ?>

                <?php if (!empty($desc_tirage)) : ?>

                    <p><?php echo esc_html($desc_tirage); ?></p>

                <?php endif; ?>

                <?php if (!empty($recompense_tirage)) : ?>

                    <?php foreach ($recompense_tirage as $recompense) : ?>

                        <p>
                            <?php echo esc_html($recompense["recompense-tirage"] ?? ""); ?>
                        </p>

                    <?php endforeach; ?>

                <?php endif; ?>

            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <?php if (!empty($img_tirage)) : ?>

                    <img src="<?php echo esc_url($img_tirage["url"] ?? $img_tirage); ?>" alt="" class="w-full h-60 rounded-sm object-cover">

                <?php endif; ?>

            </div>

        </div>

    </section>

<?php endif; ?>

<?php get_footer(); ?>
