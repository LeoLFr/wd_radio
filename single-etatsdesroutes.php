<?php

if (has_category('actualites')) {
    include get_template_directory() . '/single-actualite.php';
    return;
}

get_header();

?>


<section class="min-h-screen">
    <?php
    $lieux = get_field("lieux");
    ?>

    <article class="w-full">
        <div class="w-full h-[50vh] overflow-hidden pb-10">

            <?php the_post_thumbnail('large', [
                'class' => 'w-full h-full object-cover object-center'
            ]); ?>

        </div>
        <div class="container">
            <a class="text-md color border-3 rounded-xl rounded-tl-none bg-[#FF8600] p-2 my-10 text-center border-b-9 border-r-9 border-black hover:bg-[#A768F4] hover:text-white hover:border-b-6 hover:border-r-6 transition-all" href="./etat-des-routes">RETOUR</a>

            <p class="text-4xl md:text-6xl font-bold uppercase m-0whitespace-nowrap mt-8"><?php the_title(); ?></p>

            <?php // On affiche les lieux seulement s'il y en a (sinon implode() plante) 
            ?>
            <?php if (is_array($lieux) && !empty($lieux)) : ?>
                <p class="text-lg opacity-60 font-semibold mt-3 mb-8"><?php echo esc_html(implode(', ', $lieux)); ?></p>
            <?php endif; ?>

            <div class="pb-15">
                <div class="bg-(--color-beige) w-full rounded-md border-3 border-b-7 border-r-7 p-8">
                    <?php the_content(); ?>
                </div>
            </div>

        </div>

    </article>
</section>

<?php get_footer();
