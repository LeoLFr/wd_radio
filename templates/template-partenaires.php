<?php

/*
Template Name: Devenir partenaire
*/

get_header();

$form_partenaire = get_field("form-partenaire");

$title_form_partenaire = $form_partenaire["form-title-partenaire"] ?? "";
$form_description_partenaire_rep = $form_partenaire["form-description-partenaire-rep"] ?? [];
$link_form_partenaire = $form_partenaire["link-form-partenaire"] ?? "";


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
            <a href="<?php echo esc_url(home_url('/devenir-partenaire/')); ?>" class="group relative isolate inline-block rounded-sm font-semibold text-dark md:px-2 py-1 transition-colors duration-300 hover:text-white">
                <span class="absolute inset-0 z-[-1] origin-left scale-x-0 rounded-sm bg-orange-flash transition-transform duration-300 ease-out group-hover:scale-x-100"></span>
                Devenir partenaire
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
                    <?php echo esc_html($title_form_partenaire); ?>
                </h2>

                <?php if (!empty($form_description_partenaire_rep)) : ?>
                    <?php foreach ($form_description_partenaire_rep as $description) : ?>

                        <p class="lg:w-2/3 w-full text-neutral-600 mt-1"><?php echo esc_html($description["form-description-partenaire"] ?? ""); ?></p>

                    <?php endforeach; ?>
                <?php endif; ?>

                <?php if (!empty($link_form_partenaire)) : ?>
            </div>
            <a href="<?php echo esc_url($link_form_partenaire["url"]); ?>" target="<?php echo esc_attr($link_form_partenaire["target"] ?: "_self"); ?>"
                class="whitespace-nowrap text-lg border-3 p-3 font-semibold shadow-[8px_8px_0px_#000] hover:shadow-[6px_6px_0px_#000] hover:bg-orange-flash hover:border-black hover:text-beige transition-all duration-150"><?php echo esc_html($link_form_partenaire["title"]); ?> </a>

        <?php endif; ?>
        </div>
    </div>
</section>

<?php get_footer(); ?>