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
$mail_contact = $contact["mail-contact"] ?? "";
$number_contact = $contact["number-contact"] ?? "";

// voir la structure
// var_dump($conseiladmin);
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

    <a href="<?php echo esc_url(home_url('/')); ?>" class="group relative isolate inline-block rounded-sm px-2 py-1 mb-10 text-xl font-semibold text-thv01-text transition-colors duration-300 hover:text-white"><span class="absolute inset-0 z-[-1] origin-left scale-x-0 rounded-sm bg-orange-flash transition-transform duration-300 ease-out group-hover:scale-x-100"></span>Retour à l'accueil</a>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-10 items-start">

        <div class="flex flex-col gap-4">

            <h2 class="mb-8 font-semibold text-2xl md:text-3xl"><?php echo esc_html($title_mission); ?></h2>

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

$couleurs = [
    ["couleur" => "var(--OrangeLight)", "texte" => "var(--Beige)"],
    ["couleur" => "var(--Purple)",      "texte" => "var(--Beige)"],
    ["couleur" => "var(--OrangeFlash)",  "texte" => "var(--Beige)"],
];

$position = 0;
?>

<section class="bg-beige container py-[3vw] relative z-10">

    <h2 class="mb-8 font-semibold text-2xl md:text-3xl"><?php echo esc_html($title_admin); ?></h2>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10 lg:gap-14">

        <?php foreach ($membres as $index => $membre) : ?>

            <?php

            if (empty($membre['nom'])) continue;

            $couleur = $couleurs[$position % count($couleurs)];
            $position++;

            $image = $membre['image']['url'] ?? $membre['image'];

            ?>

            <div style="--slot-color: <?php echo esc_attr($couleur["couleur"]); ?>; --slot-text: <?php echo esc_attr($couleur["texte"]); ?>" class="relative flex flex-col gap-6 border-(--slot-color) border-2 rounded-xl rounded-tl-none border-b-4 border-r-4 p-6 hover:bg-(--slot-color) hover:text-(--slot-text) transition-all duration-300">

                <button type="button" class="voir-plus absolute inset-0 z-10 cursor-pointer rounded-xl rounded-tl-none focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-dark" data-member="<?php echo $index; ?>" aria-haspopup="dialog" aria-label="Voir le profil de <?php echo esc_attr($membre['nom']); ?>"></button>

                <?php if ($image) : ?>

                    <img src="<?php echo esc_url($image); ?>" alt="<?php echo esc_attr($membre['nom']); ?>" class="w-full h-56 object-cover object-top rounded-md">

                <?php endif; ?>

                <div class="flex-1">

                    <?php if ($membre['poste']) : ?>

                        <p class="text-sm uppercase font-semibold opacity-80 mb-2">
                            <?php echo esc_html($membre['poste']); ?>
                        </p>

                    <?php endif; ?>

                    <h3 class="text-2xl font-semibold">
                        <?php echo esc_html($membre['nom']); ?>
                    </h3>

                </div>

            </div>

        <?php endforeach; ?>

    </div>

    <div class="hidden" id="membres-data">
        <?php foreach ($membres as $index => $membre) : ?>
            <?php if (empty($membre['nom'])) continue; ?>
            <div data-member-content="<?php echo $index; ?>" data-image="<?php echo esc_url($membre['image']['url'] ?? $membre['image']); ?>" data-nom="<?php echo esc_attr($membre['nom']); ?>" data-poste="<?php echo esc_attr($membre['poste']); ?>">
                <?php echo wp_kses_post($membre['description']); ?>
            </div>
        <?php endforeach; ?>
    </div>

</section>

<!-- section : contact -->

<section class="bg-beige container py-[3vw] relative z-10">

    <h2 class="mb-8 font-semibold text-2xl md:text-3xl"><?php echo esc_html($title_contact); ?></h2>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-10 sm:gap-14 max-w-3xl">

        <?php if (!empty($mail_contact)) : ?>

            <a href="mailto:<?php echo esc_attr($mail_contact); ?>" style="--slot-color: var(--OrangeFlash); --slot-text: var(--Beige)" class="border-(--slot-color) border-2 rounded-xl rounded-tl-none border-b-4 border-r-4 p-8 hover:bg-(--slot-color) hover:text-(--slot-text) transition-all duration-300">

                <p class="text-sm uppercase font-semibold opacity-80 mb-4">Courriel</p>

                <p class="text-xl font-semibold break-all">
                    <?php echo esc_html($mail_contact); ?>
                </p>

            </a>

        <?php endif; ?>

        <?php if (!empty($number_contact)) : ?>

            <?php $tel_link = preg_replace('/[^0-9+]/', '', $number_contact); ?>

            <a href="tel:<?php echo esc_attr($tel_link); ?>" style="--slot-color: var(--Purple); --slot-text: var(--Beige)" class="border-(--slot-color) border-2 rounded-xl rounded-tl-none border-b-4 border-r-4 p-8 hover:bg-(--slot-color) hover:text-(--slot-text) transition-all duration-300">

                <p class="text-sm uppercase font-semibold opacity-80 mb-4">Téléphone</p>

                <p class="text-xl font-semibold">
                    <?php echo esc_html($number_contact); ?>
                </p>

            </a>

        <?php endif; ?>

    </div>

</section>

<!-- section : confidentialité -->

<section class="bg-beige container py-[3vw] relative z-10">

    <h2 class="mb-8 font-semibold text-2xl md:text-3xl"><?php echo esc_html($title_confidentialite); ?></h2>

    <?php if (!empty($description_confidentialite)) : ?>
        <div class="text-base leading-relaxed">
            <?php echo esc_html($description_confidentialite); ?>
        </div>
    <?php endif; ?>

</section>

<!-- modal du membre -->

<div id="carte-membre" class="fixed inset-0 z-50 flex items-center justify-center p-4 opacity-0 invisible pointer-events-none transition-opacity duration-300" role="dialog" aria-modal="true" aria-labelledby="carte-nom">

    <div class="carte-backdrop absolute inset-0 bg-dark/70" data-carte-close></div>

    <div class="carte-content relative bg-beige text-dark rounded-xl rounded-tl-none border-purple border-2 border-b-4 border-r-4 w-full max-w-2xl max-h-[60vh] overflow-y-auto p-6 scale-95 transition-transform duration-300">

        <div class="flex items-start justify-between gap-4">

            <div class="min-w-0">
                <p class="carte-poste text-sm uppercase font-semibold opacity-80 mb-1"></p>
                <h3 id="carte-nom" class="carte-nom text-2xl font-semibold"></h3>
            </div>

            <button type="button" class="shrink-0 w-8 h-8 flex items-center justify-center rounded-md bg-dark text-beige hover:bg-beige hover:text-dark cursor-pointer transition-all duration-300" data-carte-close aria-label="Fermer">&#10005;</button>

        </div>

        <div class="carte-description text-base leading-normal opacity-80 mt-3"></div>

    </div>

</div>

<?php get_footer(); ?>