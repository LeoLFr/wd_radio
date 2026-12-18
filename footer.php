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
    'orderby'     => ['menu_order' => 'ASC', 'title' => 'ASC'],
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

$page_confidentialite = get_page_by_path('confidentialite');
$url_confidentialite  = $page_confidentialite ? get_permalink($page_confidentialite) : '#';
$page_accessibilite = get_page_by_path('accessibilite');
$url_accessibilite  = $page_accessibilite ? get_permalink($page_accessibilite) : '#';
$page_politique_rotation = get_page_by_path('politique-de-rotation-musicale');

$url_politique_rotation = $page_politique_rotation
  ? get_permalink($page_politique_rotation)
  : '';
?>

</main>

<div class="bg-beige container justify-center z-20 pt-10 md:pt-15">
  <div class="bg-dark/3 md:flex">
    <div class="w-full rounded-md p-6 md:p-10 lg:p-15">
      <p class="text-2xl md:text-3xl font-semibold mt-5 bg-orange-flash">Quelques sous pour un don?</p>
      <p>Contactez-nous via notre adresse email ou par téléphone!</p>
    </div>
    <div class="w-full rounded-md px-6 pb-6 md:p-10 lg:p-15">
      <p class="text-2xl md:text-3xl font-semibold mt-5">radiolamatanie@gmail.com</p>
      <p>
        581-232-7434</p>
    </div>
  </div>
</div>


<div class="bg-beige container flex justify-center py-10 md:py-15 z-20">
  <div class="bg-dark/3 w-full rounded-md p-6 md:p-10 lg:p-15">

    <h3 class="text-xl md:text-2xl uppercase">Inscrivez-vous à notre infolettre</h3>

    <form action="#" method="post" class="mt-6 md:mt-10">

      <div class="flex flex-col gap-8 md:flex-row lg:gap-25">

        <div class="flex w-full flex-col gap-6 md:w-1/2 md:gap-10">
          <input
            class="w-full border-b border-dark/30 px-4 py-2 text-lg md:text-2xl focus:outline-none focus:border-b-3 focus:border-purple"
            type="text" id="prenom" name="prenom" placeholder="Prénom" aria-label="Prénom" autocomplete="given-name">

          <input
            class="w-full border-b border-dark/30 px-4 py-2 text-lg md:text-2xl focus:outline-none focus:border-b-3 focus:border-purple"
            type="text" id="nom" name="nom" placeholder="Nom" aria-label="Nom" autocomplete="family-name">

          <input
            class="w-full border-b border-dark/30 px-4 py-2 text-lg md:text-2xl focus:outline-none focus:border-b-3 focus:border-purple"
            type="email" id="email" name="email" placeholder="Votre email" aria-label="Votre email" autocomplete="email">
        </div>

        <div class="flex w-full md:w-1/2">
          <textarea
            class="h-full min-h-40 w-full resize-none border-b border-dark/30 px-4 py-2 text-lg md:text-2xl focus:outline-none focus:border-b-3 focus:border-purple"
            name="comment" id="comment" placeholder="Écris ton message ici" aria-label="Votre message"></textarea>
        </div>

      </div>

      <div class="mt-8 md:mt-10">
        <button
          type="submit"
          class="w-full cursor-pointer border-3 p-3 text-center text-base font-semibold whitespace-nowrap shadow-[8px_8px_0px_#000] transition-all duration-150 hover:border-black hover:bg-orange-flash hover:text-beige hover:shadow-[6px_6px_0px_#000] sm:w-auto md:text-lg">
          S'INSCRIRE
        </button>
      </div>

    </form>
  </div>
</div>

<footer class="bg-beige px-3 sm:px-5">

  <div class="rounded-t-md bg-purple py-8 md:py-10 max-lg:pb-28">

    <div class="container px-4 pb-5 text-beige md:px-0 md:pb-7"></div>

    <div class="h-0.5 w-full bg-beige"></div>


    <div class="container grid grid-cols-[repeat(auto-fit,minmax(11rem,1fr))] gap-8 px-4 pt-8 md:gap-10 md:px-0 md:pt-10">

      <?php if (!empty($colonnes)) : ?>

        <?php foreach ($colonnes as $colonne) : ?>
          <div>
            <p class="mb-4 text-sm uppercase text-beige opacity-60 md:mb-6"><?php echo esc_html($colonne['titre']); ?></p>

            <ul class="flex flex-col gap-3 text-beige md:gap-2">

              <?php foreach ($colonne['pages'] as $page) : ?>
                <li>
                  <a href="<?php echo esc_url(get_permalink($page)); ?>" class="text-lg uppercase transition-opacity hover:opacity-70 md:text-xl">
                    <?php echo esc_html(get_the_title($page)); ?>
                  </a>

                  <?php if (!empty($page->post_excerpt)) : ?>
                    <span class="block text-sm opacity-60"><?php echo esc_html($page->post_excerpt); ?></span>
                  <?php endif; ?>
                </li>
              <?php endforeach; ?>

            </ul>
          </div>
        <?php endforeach; ?>

      <?php elseif (current_user_can('edit_theme_options')) : ?>

        <p class="py-10 text-xl text-beige">Aucune page dans le menu</p>

      <?php endif; ?>

      <div class="flex flex-col gap-3 text-beige md:gap-2">
        <p class="mb-1 text-sm uppercase text-beige opacity-60 md:mb-4">Truc ici</p>

        <a href="<?php echo esc_url($url_confidentialite); ?>" class="text-lg uppercase transition-opacity hover:opacity-70 md:text-xl">Confidentialité</a>
        <a href="<?php echo esc_url($url_accessibilite); ?>" class="text-lg uppercase transition-opacity hover:opacity-70 md:text-xl">Accessibilité</a>
        <a href="<?php echo esc_url($url_politique_rotation); ?>" class="text-lg uppercase transition-opacity hover:opacity-70 md:text-xl">Politique de rotation musicale</a>
      </div>

    </div>

    <div class="container grid grid-cols-1 items-center gap-6 px-4 pt-8 text-beige sm:grid-cols-2 md:gap-10 md:px-0 md:pt-10 lg:grid-cols-4">

      <img
        src="<?php echo get_template_directory_uri(); ?>/assets/images/Logo-white.svg"
        alt="logo de la radio communautaire"
        class="h-32 w-32 object-contain object-[75%_35%] md:h-45 md:w-45">

      <div>
        <a href="mailto:radiolamatanie@gmail.com" class="break-all transition-opacity hover:opacity-70">radiolamatanie@gmail.com</a>
      </div>

      <div>
        <a href="tel:+15812327434" class="transition-opacity hover:opacity-70">581-232-7434</a>
      </div>

    </div>

    <!-- <p>&copy; <?php echo date('Y'); ?> Radio communautaire de la Matanie</p> -->

  </div>

</footer>



<!-- widget radio -->
<div id="radio-widget" data-titre-url="<?php echo esc_url(rest_url('radio/v1/titre')); ?>" class="fixed bottom-6 right-6 z-999 w-70 select-none max-lg:bottom-0 max-lg:left-0 max-lg:right-0 max-lg:w-full">

  <div id="radio-card" class="relative z-9999 w-full rounded-2xl border-2 border-purple-dark bg-purple p-1 font-sans shadow-[0_12px_32px_rgba(0,0,0,0.15)] max-lg:flex max-lg:items-center max-lg:gap-3 max-lg:rounded-none max-lg:border-x-0 max-lg:border-b-0 max-lg:p-2.5 max-lg:pb-[calc(0.625rem+env(safe-area-inset-bottom))] max-lg:shadow-[0_-6px_20px_rgba(0,0,0,0.15)]">

    <div class="rounded-xl bg-beige px-6 pb-4 pt-3 text-center text-dark max-lg:order-1 max-lg:grid max-lg:min-w-0 max-lg:flex-1 max-lg:grid-cols-[auto_1fr] max-lg:items-center max-lg:gap-x-2 max-lg:gap-y-1 max-lg:rounded-xl max-lg:px-2.5 max-lg:py-2 max-lg:text-left">

      <div class="flex items-center justify-end gap-2 text-sm font-bold text-orange-flash max-lg:col-start-2 max-lg:row-start-1 max-lg:justify-start max-lg:text-[10px]">
        <span>En direct</span>
        <span id="radio-dot" class="size-3.5 rounded-full bg-orange-flash opacity-40 transition-opacity max-lg:size-2"></span>
      </div>

      <p class="mt-2 text-6xl font-bold leading-none tracking-tight max-lg:col-start-1 max-lg:row-span-2 max-lg:row-start-1 max-lg:mt-0 max-lg:text-3xl">
        88.5
      </p>

      <div class="mt-3 max-lg:col-start-2 max-lg:row-start-2 max-lg:mt-0 max-lg:flex max-lg:min-w-0 max-lg:flex-col max-lg:gap-0">
        <p class="text-xs font-bold max-lg:text-[9px]">En ce moment :</p>
        <p id="radio-title" data-unused class="text-sm font-semibold leading-tight text-neutral-400 max-lg:min-w-0 max-lg:truncate max-lg:text-[10px]">
          WIT FM en direct
        </p>
      </div>

    </div>

    <div class="flex w-full flex-col items-center justify-center max-lg:order-3 max-lg:w-auto max-lg:shrink-0">

      <button type="button" id="radio-play" aria-label="Lecture / pause" class="mt-3 flex h-16 w-1/2 items-center justify-center rounded-2xl bg-beige/20 transition hover:brightness-125 active:scale-[0.98] max-lg:mt-0 max-lg:h-12 max-lg:w-12 max-lg:rounded-xl">

        <svg id="radio-icon-play" viewBox="0 0 24 24" class="size-9 text-beige max-lg:size-6" fill="currentColor">
          <path d="M8 5.5v13a1 1 0 0 0 1.5.86l10.5-6.5a1 1 0 0 0 0-1.72L9.5 4.64A1 1 0 0 0 8 5.5Z" />
        </svg>

        <span id="radio-icon-pause" hidden class="flex gap-2.5 max-lg:gap-1.5">
          <span class="h-9 w-3 rounded-full bg-beige max-lg:h-6 max-lg:w-2"></span>
          <span class="h-9 w-3 rounded-full bg-beige max-lg:h-6 max-lg:w-2"></span>
        </span>

      </button>
    </div>

    <div class="mt-3 mb-2 lg:flex items-center gap-1 px-2 max-lg:order-2 max-lg:mt-0 max-lg:mb-0 max-lg:w-24 max-lg:shrink-0 hidden">

      <svg viewBox="0 0 24 24" class="size-5 shrink-0 text-beige" fill="currentColor">
        <path d="M3 9v6h4l5 4V5L7 9H3Z" />
      </svg>

      <input type="range" id="radio-volume" min="0" max="1" step="0.01" value="1" aria-label="Volume" style="--vol: 100%" class="h-2 w-full min-w-0 cursor-pointer appearance-none rounded-full bg-[linear-gradient(to_right,var(--Beige)_var(--vol),var(--PurpleDark)_var(--vol))]
      [&::-webkit-slider-thumb]:size-4 [&::-webkit-slider-thumb]:appearance-none [&::-webkit-slider-thumb]:rounded-full
      [&::-webkit-slider-thumb]:border-2 [&::-webkit-slider-thumb]:border-purple-dark [&::-webkit-slider-thumb]:bg-orange-flash
      [&::-moz-range-thumb]:size-4 [&::-moz-range-thumb]:rounded-full [&::-moz-range-thumb]:border-2
      [&::-moz-range-thumb]:border-purple-dark [&::-moz-range-thumb]:bg-orange-flash">

    </div>

  </div>
</div>

<?php wp_footer(); ?>
</body>

</html>