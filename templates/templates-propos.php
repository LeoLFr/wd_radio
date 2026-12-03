<?php

/*
Template Name: À propos
*/

get_header();

// call pour récupérer les champs ACF de mission
$notremission = get_field("notre-mission");
$title_mission = $notremission["title-mission"] ?? "";
$image_mission_1 = $notremission["image-mission-1"] ?? "";
$image_mission_2 = $notremission["image-mission-2"] ?? "";

// call pour récupérer les champs ACF d'administration
$conseiladmin = get_field("conseil-admin");
$title_admin = $conseiladmin["title-admin"] ?? "";
$nom_admin = $conseiladmin["nom-admin"] ?? [];
$poste_admin = $conseiladmin["poste-admin"] ?? [];
$description_admin = $conseiladmin["description-admin"] ?? [];
$membre_admin_1 = $conseiladmin["membre-admin-1"] ?? "";
$membre_admin_2 = $conseiladmin["membre-admin-2"] ?? "";
$membre_admin_3 = $conseiladmin["membre-admin-3"] ?? "";
$membre_admin_4 = $conseiladmin["membre-admin-4"] ?? "";
$membre_admin_5 = $conseiladmin["membre-admin-5"] ?? "";
$poste_admin_1 = $conseiladmin["poste-admin-1"] ?? "";
$poste_admin_2 = $conseiladmin["poste-admin-2"] ?? "";
$poste_admin_3 = $conseiladmin["poste-admin-3"] ?? "";
$poste_admin_4 = $conseiladmin["poste-admin-4"] ?? "";
$poste_admin_5 = $conseiladmin["poste-admin-5"] ?? "";

// call pour récupérer les champs ACF de confidentialité
$confidentialite = get_field("confidentialite");
$title_confidentialite = $confidentialite["title-confidentialite"] ?? "";
$description_confidentialite = $confidentialite["description-confidentialite"] ?? "";

// call pour récupérer les champs ACF de contact
$contact = get_field("contact");
$title_contact = $contact["title-contact"] ?? "";
$email_contact = $contact["mail-contact"] ?? "";
$number_contact = $contact["number-contact"] ?? "";

// voir la structure
// var_dump($conseiladmin);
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

                    <div class="absolute top-0 bottom-0 left-[-100vw] right-0 bg-beige
                        rounded-tr-xl
                        after:content-[''] after:absolute
                        after:bottom-0 after:-right-4
                        after:w-4 after:h-4
                        after:rounded-bl-xl
                        after:shadow-[-4px_4px_0_0_#FFFBEF]">
                    </div>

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

<!-- section : notre mission -->

<section class="bg-beige container py-[3vw] relative z-10">

    <div class="grid grid-cols-1 md:grid-cols-2 gap-10 items-start">

        <div class="flex flex-col gap-4">

            <h2 class="mb-4 font-bold text-xl color-dark"><?php echo esc_html($title_mission); ?></h2>

            <?php if (!empty($notremission["description-mission"])) : ?>

                <?php foreach ($notremission["description-mission"] as $description_mission) : ?>

                    <p><?php echo esc_html($description_mission["description-mission"]); ?></p>

                <?php endforeach; ?>

            <?php endif; ?>

        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <?php if (!empty($image_mission_1)) : ?>
                <img src="<?php echo esc_url($image_mission_1["url"] ?? $image_mission_1); ?>" alt="" class="w-full h-60 rounded-sm object-cover">
            <?php endif; ?>

            <?php if (!empty($image_mission_2)) : ?>
                <img src="<?php echo esc_url($image_mission_2["url"] ?? $image_mission_2); ?>" alt="" class="w-full h-60 rounded-sm object-cover">
            <?php endif; ?>
        </div>

    </div>

</section>

<!-- section : conseil d'administration -->

<?php
$membres = [
    [
        'image' => $membre_admin_1,
        'nom' => $nom_admin[0]['nom-admin'] ?? '',
        'poste' => $poste_admin[0]['poste-admin'] ?? '',
        'description' => $description_admin[0]['description-admin'] ?? ''
    ],
    [
        'image' => $membre_admin_2,
        'nom' => $nom_admin[1]['nom-admin'] ?? '',
        'poste' => $poste_admin[1]['poste-admin'] ?? '',
        'description' => $description_admin[1]['description-admin'] ?? ''
    ],
    [
        'image' => $membre_admin_3,
        'nom' => $nom_admin[2]['nom-admin'] ?? '',
        'poste' => $poste_admin[2]['poste-admin'] ?? '',
        'description' => $description_admin[2]['description-admin'] ?? ''
    ],
    [
        'image' => $membre_admin_4,
        'nom' => $nom_admin[3]['nom-admin'] ?? '',
        'poste' => $poste_admin[3]['poste-admin'] ?? '',
        'description' => $description_admin[3]['description-admin'] ?? ''
    ],
    [
        'image' => $membre_admin_5,
        'nom' => $nom_admin[4]['nom-admin'] ?? '',
        'poste' => $poste_admin[4]['poste-admin'] ?? '',
        'description' => $description_admin[4]['description-admin'] ?? ''
    ]
];
?>

<section class="bg-beige container py-[3vw] relative z-10">

<h2 class="mb-4 font-bold text-xl color-dark"><?php echo esc_html($title_admin); ?></h2>

<div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">

    <?php foreach ($membres as $index => $membre) : ?>

        <?php if (empty($membre['nom'])) continue; ?>

        <article class="bg-amber-100 rounded-lg overflow-hidden border-3 border-b-7 border-r-7 flex flex-col">

            <div class="relative">

                <img src="<?php echo esc_url($membre['image']['url'] ?? $membre['image']); ?>"
                     alt="<?php echo esc_attr($membre['nom']); ?>"
                     class="w-full h-48 object-cover">

                <div class="absolute inset-x-0 bottom-0 bg-linear-to-t from-black/70 to-transparent p-3 text-white">
                    <h3 class="text-sm font-bold leading-tight"><?php echo esc_html($membre['nom']); ?></h3>
                    <p class="text-xs italic opacity-90"><?php echo esc_html($membre['poste']); ?></p>
                </div>

            </div>

            <button type="button"
                    class="voir-plus mt-auto cursor-pointer p-3 text-sm font-semibold color-dark hover:opacity-70 transition"
                    data-member="<?php echo $index; ?>"
                    aria-haspopup="dialog">
                Voir plus
            </button>

        </article>

    <?php endforeach; ?>

</div>

    <div class="hidden" id="membres-data">
        <?php foreach ($membres as $index => $membre) : ?>
            <?php if (empty($membre['nom'])) continue; ?>
            <div data-member-content="<?php echo $index; ?>"
                 data-image="<?php echo esc_url($membre['image']['url'] ?? $membre['image']); ?>"
                 data-nom="<?php echo esc_attr($membre['nom']); ?>"
                 data-poste="<?php echo esc_attr($membre['poste']); ?>">
                <?php echo wp_kses_post($membre['description']); ?>
            </div>
        <?php endforeach; ?>
    </div>

    <div id="carte-membre" class="fixed inset-0 z-50 flex items-center justify-center p-4 opacity-0 invisible pointer-events-none transition-opacity duration-300" role="dialog" aria-modal="true" aria-labelledby="carte-nom">

        <div class="carte-backdrop absolute inset-0 bg-black/60" data-carte-close></div>

      <div class="carte-content relative bg-amber-100 rounded-lg border-3 border-b-7 border-r-7 max-w-md w-full max-h-[85vh] overflow-y-auto grid md:grid-cols-2 scale-95 transition-transform duration-300">

    <button type="button" class="absolute top-2 right-2 z-10 bg-white rounded-full w-8 h-8 flex items-center justify-center shadow hover:bg-gray-100 transition" data-carte-close aria-label="Fermer"> &#10005;</button>

    <img src="" alt="" class="carte-image w-full h-48 md:h-full object-cover">

    <div class="p-4 flex flex-col gap-2">
        <h3 id="carte-nom" class="carte-nom text-lg font-bold color-dark"></h3>
        <p class="carte-poste text-sm italic color-dark"></p>
        <div class="carte-description text-sm leading-relaxed"></div>
    </div>

    </div>
    </div>

</section>

<!-- section : contact -->

<section class="bg-beige container py-[3vw] relative z-10">

    <h2 class="mb-4 font-bold text-xl color-dark"><?php echo esc_html($title_contact); ?></h2>

    <div class="flex flex-col gap-3 text-base leading-relaxed">

        <?php if (!empty($mail_contact)) : ?>
            <a href="mailto:<?php echo esc_attr($mail_contact); ?>" class="hover:underline">
                <?php echo esc_html($mail_contact); ?>
            </a>
        <?php endif; ?>

        <?php if (!empty($number_contact)) : ?>
            <?php $tel_link = preg_replace('/[^0-9+]/', '', $number_contact); ?>
            <a href="tel:<?php echo esc_attr($tel_link); ?>" class="hover:underline">
                <?php echo esc_html($number_contact); ?>
            </a>
        <?php endif; ?>

    </div>

</section>

<!-- section : confidentialité -->

<section class="bg-beige container py-[3vw] relative z-10">

    <h2 class="mb-4 font-bold text-xl color-dark"><?php echo esc_html($title_confidentialite); ?></h2>

    <?php if (!empty($description_confidentialite)) : ?>
        <div class="text-base leading-relaxed">
            <?php echo esc_html($description_confidentialite); ?>
        </div>
    <?php endif; ?>

</section>

<?php get_footer(); ?>