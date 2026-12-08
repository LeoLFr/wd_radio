</main>

    <div class="bg-beige container py-10">

      <div class="flex flex-col gap-5">
        <h3 class="text-2xl uppercase">Inscrivez-vous à notre infolettre</h3>
        <div>
          <input class="text-2xl w-9/11 lg:w-1/3 border-b border-dark/30 py-2 px-4 focus:outline-none focus:border-b-3 focus:border-purple" type="email" id="email" placeholder="Entrez votre email">
        </div>
      </div>

    </div>

    <footer class="px-5 pt-5 bg-beige">

    <div class="bg-purple rounded-t-md container py-10">
      <img src="<?php echo get_template_directory_uri(); ?>/assets/images/Logo-white.svg" alt="logo de la radio communautaire" class="object-top object-contain w-45 h-45">

      <p>&copy; <?php echo date('Y'); ?></p>

    </div>






        <!-- <div class="flex flex-col gap-3">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/Logo-white.svg" alt="logo de la radio communautaire" class="flex justify-start object-contain w-45 h-45">
            <p>&copy; <?php echo date('Y'); ?></p>

            <div class="flex flex-col w-full">

                <p class="pb-5">INSCRIVEZ-VOUS À NOTRE INFOLETTRE</p>

            <div class="border-b-2 border-beige mb-5"></div>

                <p class="pb-5">ENTREZ VOTRE COURRIEL ...</p>
            </div>


            <div class="flex gap-4">

                <a href="https://www.youtube.com/" target="_blank">
                    <i class="fa-brands fa-youtube text-4xl"></i>
                </a>
                <a href="#">
                    <i class="fa-brands fa-facebook text-4xl"></i>
                </a>
                
            </div>
        </div>

        <div class="flex flex-col gap-5 items-end text-right mt-auto">
            <div>
                <p>Confidentialité</p>
                <p>Accessibilité</p>
            </div>
            <div>
                <p>radiolamatanie@gmail.com</p>
                <p>581-232-7434</p>
            </div>
            <div>
                <p>Association des radios communautaires du Québec (ARCQ)</p>
            </div>
        </div> -->
    </footer>
  






<!-- widget radio -->
<div id="radio-widget" data-stream="" class="fixed bottom-6 right-6 z-999 w-70 select-none max-lg:bottom-0 max-lg:left-0 max-lg:right-0 max-lg:w-full">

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
        <p class="text-xs font-bold max-lg:text-[9px]">Prochain titre :</p>
        <p id="radio-next" class="text-sm font-semibold leading-tight text-neutral-400 max-lg:min-w-0 max-lg:truncate max-lg:text-[10px]">
          Titre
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

<?php /* bloginfo('name'); */ ?>