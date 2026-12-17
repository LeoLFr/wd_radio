
<?php

$categories_menu = get_terms([
    'taxonomy'   => 'categorie_menu',
    'hide_empty' => true,
    'orderby'    => 'term_id',
    'order'      => 'ASC',
]);

if (is_wp_error($categories_menu)) {
    $categories_menu = [];
}

usort($categories_menu, function ($a, $b) {

    $ordreA = (int) get_term_meta($a->term_id, 'ordre', true);
    $ordreB = (int) get_term_meta($b->term_id, 'ordre', true);

    if ($ordreA === $ordreB) {
        return $a->term_id - $b->term_id;
    }

    return $ordreA - $ordreB;

});

$colonnes = [];

foreach ($categories_menu as $categorie) {

    $pages_categorie = get_posts([
        'post_type'   => 'page',
        'post_status' => 'publish',
        'numberposts' => -1,
        'orderby'     => [
            'menu_order' => 'ASC',
            'title'      => 'ASC'
        ],
        'tax_query'   => [
            [
                'taxonomy' => 'categorie_menu',
                'field'    => 'term_id',
                'terms'    => $categorie->term_id,
            ],
        ],
    ]);

    $colonnes[] = [
        'titre' => $categorie->name,
        'pages' => $pages_categorie,
    ];

}

?>

<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>

    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <?php wp_head(); ?>

</head>

<body <?php body_class(); ?>>

    <?php wp_body_open(); ?>

    <header class="fixed z-99 top-0 w-full">


        <div class="header-barre-JS relative z-10 flex justify-between md:py-0 py-2 container bg-beige items-center overflow-hidden">

            <div class="flex items-center">

                <div class="md:h-18 md:w-26 h-12 w-18 object-cover flex items-center rounded-lg px-1 py-3 cursor-pointer">

                    <?php if (has_custom_logo()) {
                        the_custom_logo();
                    } ?>

                </div>

            </div>

            <div class="flex items-center gap-2 md:gap-5">


                <div class="bg-black px-1 py-1 flex rounded-lg items-center justify-center w-12 h-12 cursor-pointer recherche-JS hover:outline-purple hover:outline-1">

                    <div class="flex gap-0.5 bg-beige rounded-md h-10 w-10 items-center justify-center">

                        <img
                            src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/search.svg'); ?>"
                            class="h-6 w-6 object-cover"
                            alt="Rechercher"
                        >

                    </div>

                </div>


                <div class="bg-dark px-1 py-3 md:flex rounded-lg h-12 items-center gap-5 cursor-pointer menu-JS hover:outline-purple hover:outline-1 hidden">

                    <div class="ml-3 font-semibold menu-label text-beige">
                        Menu
                    </div>

                    <div class="flex gap-0.5 bg-beige rounded-md h-10 w-10 items-center justify-center">

                        <span class="bg-dark h-4 w-0.5 menu-icone-1-JS"></span>
                        <span class="bg-dark h-5 w-0.5 menu-icone-2-JS"></span>
                        <span class="bg-dark h-2 w-0.5 menu-icone-3-JS"></span>

                    </div>

                </div>


                <div class="md:hidden flex h-12 w-12 items-center justify-center rounded-lg bg-dark hover:outline-purple hover:outline-1 cursor-pointer menu-JS">

                    <div class="flex flex-col items-center justify-center gap-[6px]">

                        <span class="menu-mobile-ligne-1 block h-0.5 w-6 bg-beige transition-transform duration-400 ease-in-out"></span>

                        <span class="menu-mobile-ligne-2 block h-0.5 w-6 bg-beige transition-transform duration-400 ease-in-out"></span>

                    </div>

                </div>

            </div>

        </div>


        <div class="menu-overlay invisible fixed top-0 right-0 w-full bg-purple text-white overflow-y-auto shadow-sm">

            <div class="container pt-32 pb-15">

                <?php if (!empty($colonnes)) : ?>

                    <div class="grid grid-cols-1 gap-10 md:grid-cols-2 lg:grid-cols-4">

                        <?php foreach ($colonnes as $colonne) : ?>

                            <div>

                                <p class="mb-6 text-sm uppercase opacity-60">
                                    <?php echo esc_html($colonne['titre']); ?>
                                </p>

                                <ul class="flex flex-col gap-4">

                                    <?php foreach ($colonne['pages'] as $page) : ?>

                                        <li>

                                            <a
                                                href="<?php echo esc_url(get_permalink($page)); ?>"
                                                class="text-2xl uppercase transition-opacity hover:opacity-70"
                                            >
                                                <?php echo esc_html(get_the_title($page)); ?>
                                            </a>

                                            <?php if (!empty($page->post_excerpt)) : ?>

                                                <span class="block text-sm opacity-60">
                                                    <?php echo esc_html($page->post_excerpt); ?>
                                                </span>

                                            <?php endif; ?>

                                        </li>

                                    <?php endforeach; ?>

                                </ul>

                            </div>

                        <?php endforeach; ?>

                    </div>

                <?php elseif (current_user_can('edit_theme_options')) : ?>

                    <p class="text-xl">
                        Aucune page dans le menu
                    </p>

                <?php endif; ?>

            </div>

        </div>

        <div class="recherche-overlay invisible fixed top-0 right-0 w-full bg-purple text-white overflow-y-auto shadow-sm">

            <div class="container min-h-[50vh] flex items-center justify-center pt-32 pb-15">

                <?php get_search_form(); ?>

            </div>

        </div>

    </header>

    <main class="min-h-screen bg-beige">
