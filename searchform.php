<form action="<?php echo esc_url(home_url('/')); ?>"
    role="search"
    id="main-search-form"
    autocomplete="off"
    class="flex items-center justify-center w-full">

    <input
        class="w-full md:max-w-1/2 mx-auto font-semibold text-beige bg-transparent focus:outline-none rounded-sm py-2 text-6xl text-left placeholder:text-beige/60"
        type="search"
        name="s"
        placeholder="Rechercher..."
        value="<?php echo esc_attr(get_search_query()); ?>">

</form>