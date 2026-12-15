<form action="<?php echo home_url("/") ?>" role="search" id="main-search-form" autocomplete="off" class="bg-black md:py-3 md:px-1 px-0.5 py-1 flex rounded-lg items-center w-12 md:w-70 h-12 hover:outline-purple hover:outline-1 justify-center md:justify-normal">
    <div class="flex gap-0.5 bg-beige rounded-md h-10 w-10 items-center justify-center">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/search.svg" class="h-6 w-6 object-cover" alt="Rechercher">
    </div>
    <input class="ml-3 font-semibold text-beige md:block hidden focus:outline-none rounded-sm py-1 px-2" type="search" name="s" placeholder="Rechercher..." value="<?php echo get_search_query(); ?>">
</form>