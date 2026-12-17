<?php

/*
Template Name: Devenir partenaire
*/

get_header();

$form_partenaire = get_field("form-partenaire");
$plan_de_visibilite = get_field("plan-de-visibilite");

$title_form_partenaire = $form_partenaire["form-title-partenaire"] ?? "";
$form_description_partenaire_rep = $form_partenaire["form-description-partenaire-rep"] ?? [];
$link_form_partenaire = $form_partenaire["link-form-partenaire"] ?? "";

$prix1 = $plan_de_visibilite["prix1"] ?? "";
$prix2 = $plan_de_visibilite["prix2"] ?? "";
$prix3 = $plan_de_visibilite["prix3"] ?? "";
$prix4 = $plan_de_visibilite["prix4"] ?? "";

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
            <span class="relative isolate inline-block rounded-sm font-semibold text-dark md:px-2 py-1">
                Devenir partenaire
            </span>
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

                <div class="justify-center items-center mt-10 hidden xl:block">
                    <table class="table-fixed w-4/5 mx-auto bg-orange-flash">
                        <thead class="mb-5">
                            <tr class="bg-purple-dark text-white">
                                <th class="p-5 text-xl">Avantages</th>
                                <th class="p-3 text-xl"><?php echo esc_html($prix1); ?></th>
                                <th class="p-3 text-xl"><?php echo esc_html($prix2); ?></th>
                                <th class="p-3 text-xl"><?php echo esc_html($prix3); ?></th>
                                <th class="p-3 text-xl"><?php echo esc_html($prix4); ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="border-b-2 border-black bg-beige p-5 font-semibold text-lg">Remerciement Facebook</td>
                                <td class="text-center border-b-2 border-black p-3 bg-orange-light">X</td>
                                <td class="text-center border-b-2 border-black p-3 bg-orange-light">X</td>
                                <td class="text-center border-b-2 border-black p-3 bg-orange-light">X</td>
                                <td class="text-center border-b-2 border-black p-3 bg-orange-light">X</td>
                            </tr>
                            <tr>
                                <td class="border-b-2 border-black bg-beige p-5 font-semibold text-lg">Petit logo sur affiche lors de
                                    réimpressions</td>
                                <td class="text-center border-b-2 border-black p-3 bg-beige">-</td>
                                <td class="text-center border-b-2 border-black p-3 bg-orange-light">X</td>
                                <td class="text-center border-b-2 border-black p-3 bg-beige">-</td>
                                <td class="text-center border-b-2 border-black p-3 bg-beige">-</td>
                            </tr>
                            <tr>
                                <td class="border-b-2 border-black bg-beige p-5 font-semibold text-lg">Grand logo sur afiche lors de
                                    réimpressions</td>
                                <td class="text-center border-b-2 border-black p-3 bg-beige">-</td>
                                <td class="text-center border-b-2 border-black p-3 bg-beige">-</td>
                                <td class="text-center border-b-2 border-black p-3 bg-orange-light">X</td>
                                <td class="text-center border-b-2 border-black p-3 bg-orange-light">X</td>
                            </tr>
                            <tr>
                                <td class="border-b-2 border-black bg-beige p-5 font-semibold text-lg">Bannière à l’événement-bénéfice</td>
                                <td class="text-center border-b-2 border-black p-3 bg-beige">-</td>
                                <td class="text-center border-b-2 border-black p-3 bg-beige">-</td>
                                <td class="text-center border-b-2 border-black p-3 bg-beige">-</td>
                                <td class="text-center border-b-2 border-black p-3 bg-orange-light">X</td>
                            </tr>
                            <tr>
                                <td class="border-b-2 border-black bg-beige p-5 font-semibold text-lg">Logo sur le site Internet</td>
                                <td class="text-center border-b-2 border-black p-3 bg-beige">-</td>
                                <td class="text-center border-b-2 border-black p-3 bg-beige">-</td>
                                <td class="text-center border-b-2 border-black p-3 bg-beige">-</td>
                                <td class="text-center border-b-2 border-black p-3 bg-orange-light">X</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="w-4/5 mt-10 mx-auto xl:hidden">

                    <div>
                        <div class="border-b-2 border-black p-5 font-bold text-5xl">
                            <?php echo esc_html($prix1); ?>
                        </div>
                        <div class="bg-beige border-b-2 border-t-2 border-black p-5">
                            <ul class="list-disc pl-4">
                                <li>Remerciement Facebook</li>
                            </ul>
                        </div>
                    </div>

                    <div class="mt-10">
                        <div class="border-b-2 border-black p-5 font-bold text-5xl">
                            <?php echo esc_html($prix2); ?>
                        </div>
                        <div class="bg-beige border-b-2 border-t-2 border-black p-5">
                            <ul class="list-disc pl-4">
                                <li>Remerciement Facebook</li>
                                <li>Petit logo sur affiche lors de réimpressions</li>
                            </ul>
                        </div>
                    </div>

                    <div class="mt-10">
                        <div class="border-b-2 border-black p-5 font-bold text-5xl">
                            <?php echo esc_html($prix3); ?>
                        </div>
                        <div class="bg-beige border-b-2 border-t-2 border-black p-5">
                            <ul class="list-disc pl-4">
                                <li>Remerciement Facebook</li>
                                <li>Grand logo sur affiche lors de réimpressions</li>
                            </ul>
                        </div>
                    </div>

                    <div class="mt-10">
                        <div class="border-b-2 border-black p-5 font-bold text-5xl">
                            <?php echo esc_html($prix4); ?>
                        </div>
                        <div class="bg-beige border-b-2 border-t-2 border-black p-5">
                            <ul class="list-disc pl-4">
                                <li>Remerciement Facebook</li>
                                <li>Grand logo sur affiche lors de réimpressions</li>
                                <li>Bannière à l’événement-bénéfice et logo sur le site Internet</li>
                            </ul>
                        </div>
                    </div>

                </div>
            </div>

            <?php if (!empty($link_form_partenaire)) : ?>

                <div class="flex mx-auto justify-center items-center">
                    <a href="<?php echo esc_url($link_form_partenaire["url"]); ?>" target="<?php echo esc_attr($link_form_partenaire["target"] ?: "_self"); ?>"
                        class="whitespace-nowrap text-lg border-3 p-3 font-semibold shadow-[8px_8px_0px_#000] hover:shadow-[6px_6px_0px_#000] hover:bg-orange-flash hover:border-black hover:text-beige transition-all duration-150"><?php echo esc_html($link_form_partenaire["title"]); ?> </a>
                </div>

            <?php endif; ?>
        </div>
    </div>
</section>

<?php get_footer(); ?>