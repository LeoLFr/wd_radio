<?php

function radio_enqueue_scripts_styles()
{
    wp_enqueue_style(
        "main",
        get_stylesheet_uri(),
        [],
        filemtime(get_stylesheet_directory() . "/style.css")
    );

    $gsap_version = "3.13.0";
    $gsap_cdn = "https://cdn.jsdelivr.net/npm/gsap@" . $gsap_version . "/dist/";

    // GSAP
    wp_enqueue_script("gsap", $gsap_cdn . "gsap.min.js", [], null, true);

    // ScrollTrigger
    wp_enqueue_script("gsap-scrolltrigger", $gsap_cdn . "ScrollTrigger.min.js", ["gsap"], null, true);

    // SplitText
    wp_enqueue_script("gsap-splittext", $gsap_cdn . "SplitText.min.js", ["gsap"], null, true);

    // Custom Ease
    wp_enqueue_script("gsap-customease", $gsap_cdn . "CustomEase.min.js", ["gsap"], null, true);

    wp_enqueue_script(
        "slider",
        get_template_directory_uri() . "/assets/scripts/slider.js",
        ["gsap", "gsap-scrolltrigger", "gsap-splittext"],
        filemtime(get_template_directory() . "/assets/scripts/slider.js"),
        true
    );

    wp_enqueue_script(
        "menu",
        get_template_directory_uri() . "/assets/scripts/menu.js",
        ["gsap", "gsap-splittext", "gsap-customease"],
        filemtime(get_template_directory() . "/assets/scripts/menu.js"),
        true
    );

    wp_enqueue_script(
        "modal",
        get_template_directory_uri() . "/assets/scripts/modal.js",
        filemtime(get_template_directory() . "/assets/scripts/modal.js"),
        true
    );

    wp_enqueue_script(
        "animation",
        get_template_directory_uri() . "/assets/scripts/animationAll.js",
        ["gsap"],
        filemtime(get_template_directory() . "/assets/scripts/animationAll.js"),
        true
    );

    wp_enqueue_script(
        'radio-widget',
        get_template_directory_uri() . '/assets/scripts/radioWidget.js',
        [],
        '1.0',
        true
    );
}

add_action("wp_enqueue_scripts", "radio_enqueue_scripts_styles");


// Lenis
function enqueue_lenis_scripts()
{

    wp_enqueue_script(
        'lenis',
        'https://unpkg.com/lenis@1.3.11/dist/lenis.min.js',
        [],
        '1.3.11',
        true
    );

    wp_enqueue_script(
        'lenis-init',
        get_template_directory_uri() . '/assets/scripts/lenis.js',
        ['lenis'],
        filemtime(get_template_directory() . '/assets/scripts/lenis.js'),
        true
    );
}

add_action('wp_enqueue_scripts', 'enqueue_lenis_scripts');




function charger_font_awesome()
{
    wp_enqueue_style(
        'font-awesome',
        'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css',
        array(),
        '6.7.2'
    );
}
add_action('wp_enqueue_scripts', 'charger_font_awesome');





function charger_font_heroicons()
{
    wp_enqueue_style(
        'font-awesome',
        'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css',
        array(),
        '6.7.2'
    );
}
add_action('wp_enqueue_scripts', 'charger_font_awesome');






function radio_setup_theme()
{
    add_theme_support("title-tag");
    add_theme_support("post-thumbnails");

    // Ajout d'un custom header
    add_theme_support("custom-header", [
        'width' => 1920,
        'height' => 1080,
        'flex-width' => true,
        'flex-height' => true
    ]);

    // Ajout d'un custom logo
    add_theme_support("custom-logo", [
        'width' => 532,
        'height' => 532,
        'flex-width' => true,
        'flex-height' => true,
        'unlink-homepage-logo' => true
    ]);

    add_theme_support("html5", [
        "search-form",
        "style",
        "script",
        "meta"
    ]);

    register_nav_menu("main-menu", __("Menu principal"));
}
add_action("after_setup_theme", "radio_setup_theme");






function radio_register_menu_categories()
{
    register_taxonomy('categorie_menu', 'page', [
        'labels' => [
            'name'          => 'Catégories du menu',
            'singular_name' => 'Catégorie du menu',
            'menu_name'     => 'Catégories du menu',
            'all_items'     => 'Toutes les catégories du menu',
            'add_new_item'  => 'Ajouter une catégorie du menu',
            'edit_item'     => 'Modifier la catégorie du menu',
            'new_item_name' => 'Nom de la nouvelle catégorie',
        ],
        'hierarchical'      => true,
        'public'            => false,
        'show_ui'           => true,
        'show_admin_column' => true,
        'show_in_rest'      => true,
        'rewrite'           => false,
        'query_var'         => false,
    ]);
}
add_action('init', 'radio_register_menu_categories');






function radio_seed_menu_categories()
{
    if (get_option('radio_menu_categories_seeded')) {
        return;
    }

    foreach (['Écouter', 'Découvrir', 'Participer'] as $nom) {
        if (!term_exists($nom, 'categorie_menu')) {
            wp_insert_term($nom, 'categorie_menu');
        }
    }

    update_option('radio_menu_categories_seeded', 1);
}
add_action('init', 'radio_seed_menu_categories', 20);

add_post_type_support('page', 'excerpt');





function wd_couleur_actu($actu_liste)
{

    $couleurs = [
        'environnement' => 'var(--PurpleDark)',
        'social'        => 'var(--OrangeFlash)',
        'politique'     => 'var(--Dark)',
        'sport'         => 'var(--Purple)',
    ];

    if (!is_array($actu_liste)) {
        $actu_liste = $actu_liste ? [$actu_liste] : [];
    }

    foreach ($actu_liste as $choix) {

        if (is_array($choix)) {
            $choix = $choix['value'] ?? '';
        }

        $cle = sanitize_title($choix);

        if (isset($couleurs[$cle])) {
            return $couleurs[$cle];
        }
    }

    return 'var(--Purple)';
}




function radio_champ_ordre_ajout()
{
?>
    <div class="form-field">
        <label for="ordre">Ordre</label>
        <input type="number" name="ordre" id="ordre" value="0">
        <p>Plus le nombre est petit, plus la colonne est à gauche dans le menu.</p>
    </div>
<?php
}
add_action('categorie_menu_add_form_fields', 'radio_champ_ordre_ajout');




function radio_champ_ordre_modif($terme)
{
    $ordre = get_term_meta($terme->term_id, 'ordre', true);
?>
    <tr class="form-field">
        <th scope="row"><label for="ordre">Ordre</label></th>
        <td>
            <input type="number" name="ordre" id="ordre" value="<?php echo esc_attr($ordre); ?>">
            <p class="description">Plus le nombre est petit, plus la colonne est à gauche dans le menu.</p>
        </td>
    </tr>
<?php
}
add_action('categorie_menu_edit_form_fields', 'radio_champ_ordre_modif');





function radio_sauvegarder_ordre($term_id)
{
    if (isset($_POST['ordre'])) {
        update_term_meta($term_id, 'ordre', (int) $_POST['ordre']);
    }
}
add_action('created_categorie_menu', 'radio_sauvegarder_ordre');
add_action('edited_categorie_menu', 'radio_sauvegarder_ordre');






function radio_ordre_de_depart()
{
    if (get_option('radio_menu_ordre_depart')) {
        return;
    }

    $ordres = ['Découvrir' => 1, 'Écouter' => 2, 'Participer' => 3];

    foreach ($ordres as $nom => $ordre) {
        $terme = get_term_by('name', $nom, 'categorie_menu');

        if ($terme && get_term_meta($terme->term_id, 'ordre', true) === '') {
            update_term_meta($terme->term_id, 'ordre', $ordre);
        }
    }

    update_option('radio_menu_ordre_depart', 1);
}
add_action('init', 'radio_ordre_de_depart', 30);




// ---------- Custom post types ----------

function radio_register_post_types()
{
    // Actualité
    register_post_type('actualite', [
        'labels' => [
            'name'          => 'Actualités',
            'singular_name' => 'Actualité',
            'menu_name'     => 'Actualités',
            'all_items'     => 'Toutes les actualités',
            'add_new_item'  => 'Ajouter une actualité',
            'edit_item'     => 'Modifier l\'actualité',
        ],
        'public'        => true,
        'has_archive'   => false,
        'rewrite'       => ['slug' => 'actualite'],
        'menu_icon'     => 'dashicons-megaphone',
        'menu_position' => 5,
        'supports'      => ['title', 'editor', 'thumbnail', 'excerpt'],
        'show_in_rest'  => true,
    ]);

    // Émission
    register_post_type('emission', [
        'labels' => [
            'name'          => 'Émissions',
            'singular_name' => 'Émission',
            'menu_name'     => 'Émissions',
            'all_items'     => 'Toutes les émissions',
            'add_new_item'  => 'Ajouter une émission',
            'edit_item'     => 'Modifier l\'émission',
        ],
        'public'        => true,
        'has_archive'   => false,
        'rewrite'       => ['slug' => 'emission'],
        'menu_icon'     => 'dashicons-microphone',
        'menu_position' => 6,
        'supports'      => ['title', 'editor', 'thumbnail', 'excerpt'],
        'show_in_rest'  => true,
    ]);


    // États des routes
    register_post_type('etatsdesroutes', [
        'labels' => [
            'name'          => 'État des routes',
            'singular_name' => 'Alerte',
            'menu_name'     => 'État des routes',
            'all_items'     => 'Toutes les alertes',
            'add_new_item'  => 'Ajouter une alerte',
            'edit_item'     => 'Modifier une alerte',
        ],
        'public'        => true,
        'has_archive'   => false,
        'rewrite'       => ['slug' => 'etatdesroutes'],
        'menu_icon'     => 'dashicons-car',
        'menu_position' => 6,
        'supports'      => ['title', 'editor', 'thumbnail', 'excerpt'],
        'show_in_rest'  => true,
    ]);

    // Vtrine locale
    register_post_type('vitrinelocale', [
        'labels' => [
            'name'          => 'Vitrine locale',
            'singular_name' => 'Vitrine',
            'menu_name'     => 'Vitrine locale',
            'all_items'     => 'Toutes les annonces',
            'add_new_item'  => 'Ajouter une annonce',
            'edit_item'     => 'Modifier une annonce',
        ],
        'public'        => true,
        'has_archive'   => false,
        'rewrite'       => ['slug' => 'vitrinelocale'],
        'menu_icon'     => 'dashicons-grid-view',
        'menu_position' => 6,
        'supports'      => ['title', 'editor', 'thumbnail', 'excerpt'],
        'show_in_rest'  => true,
    ]);
}
add_action('init', 'radio_register_post_types');











function radio_register_categories_actualites() {

    register_taxonomy('categorie_article', ['actualite'], [
        'labels' => [
            'name'              => 'Catégories d’actualités',
            'singular_name'     => 'Catégorie d’actualité',
            'menu_name'         => 'Catégories',
            'all_items'         => 'Toutes les catégories',
            'add_new_item'      => 'Ajouter une catégorie',
            'edit_item'         => 'Modifier la catégorie',
            'new_item_name'     => 'Nom de la catégorie',
            'search_items'      => 'Rechercher une catégorie',
        ],
        'hierarchical'      => true,
        'public'            => true,
        'show_ui'           => true,
        'show_admin_column' => true,
        'show_in_rest'      => true,
        'rewrite'           => ['slug' => 'categorie-actualite'],
    ]);
}

add_action('init', 'radio_register_categories_actualites');

require get_template_directory() . '/radio-titre.php';