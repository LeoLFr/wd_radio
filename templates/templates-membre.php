<?php

/*
Template Name: Devenir membre
*/

get_header();

$form_membre = get_field("form-membre");

$title_form_membre = $form_membre["form-title-membre"] ?? "";
$form_description_membre_rep = $form_membre["form-description-membre-rep"] ?? [];
$link_form_membre = $form_membre["link-form-membre"] ?? "";


?>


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
            <a href="<?php echo esc_url(home_url('/devenir-membre/')); ?>" class="group relative isolate inline-block rounded-sm font-semibold text-dark md:px-2 py-1 transition-colors duration-300 hover:text-white">
                <span class="absolute inset-0 z-[-1] origin-left scale-x-0 rounded-sm bg-orange-flash transition-transform duration-300 ease-out group-hover:scale-x-100"></span>
                Devenir membre
            </a>
        </div>
    </div>

    <h2 class="text-3xl md:text-4xl mb-6 md:mb-10 font-semibold">
        <?php the_title(); ?>
    </h2>

</section>

<section class="bg-beige container z-10 relative">

    <div class="h-[10vh]"></div>

    <div>
        <div>
            <div class="mb-10">
                <h2 class="mb-4 font-bold text-xl text-dark">
                    <?php echo esc_html($title_form_membre); ?>
                </h2>

                <?php if (!empty($form_description_membre_rep)) : ?>
                    <?php foreach ($form_description_membre_rep as $description) : ?>

                        <p class="lg:w-2/3 w-full text-neutral-600 mt-1"><?php echo esc_html($description["form-description-membre"] ?? ""); ?></p>

                    <?php endforeach; ?>
                <?php endif; ?>

                <?php if (!empty($link_form_membre)) : ?>
            </div>
            <a href="<?php echo esc_url($link_form_membre["url"]); ?>" target="<?php echo esc_attr($link_form_membre["target"] ?: "_self"); ?>"
                class="whitespace-nowrap text-lg border-3 p-3 font-semibold shadow-[8px_8px_0px_#000] hover:shadow-[6px_6px_0px_#000] hover:bg-orange-flash hover:border-black hover:text-beige transition-all duration-150"><?php echo esc_html($link_form_membre["title"]); ?> </a>

        <?php endif; ?>
        </div>
    </div>
</section>

<?php get_footer(); ?>