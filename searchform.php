<form action="<?php echo esc_url(home_url('/')); ?>"
    role="search"
    id="main-search-form"
    autocomplete="off"
    class="flex items-center justify-center w-fit mx-auto gap-5">

    <svg
        class="w-10 h-10 shrink-0 fill-beige"
        viewBox="0 0 24 24"
        xmlns="http://www.w3.org/2000/svg">

        <path d="M10.5 3a7.5 7.5 0 1 0 4.65 13.38l3.6 3.6a1 1 0 0 0 1.42-1.42l-3.6-3.6A7.5 7.5 0 0 0 10.5 3Zm0 2a5.5 5.5 0 1 1 0 11 5.5 5.5 0 0 1 0-11Z"/>
    </svg>

    <input
        class="w-full md:w-[40vw] font-semibold text-beige bg-transparent focus:outline-none border-b-2 border-transparent focus:border-beige rounded-none py-2 px-2 text-4xl text-left placeholder:text-beige/60 transition-all duration-300"
        type="search"
        name="s"
        placeholder="Cherchez ce qui jase...."
        value="<?php echo esc_attr(get_search_query()); ?>">

</form>