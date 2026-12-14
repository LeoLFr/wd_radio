
<?php

get_header();

?>

<section class="bg-beige">

    <div class="h-[15vh]"></div>

    <?php while (have_posts()) : the_post(); ?>

        <?php

            $actu_image_rep = get_field("actu-image-rep");

            // Catégories de l'actualité
            $termes = get_the_terms(get_the_ID(), 'categorie_article');

            $actu_categories = [];

            if ($termes && !is_wp_error($termes)) {
                foreach ($termes as $terme) {
                    $actu_categories[] = $terme->name;
                }
            }

            // Première image
            $premiere_image = $actu_image_rep[0]["actu-image"] ?? null;

            // Couleur personnalisée SCF
            $cat_color = get_field("actu-couleur");

            $cat_color = sanitize_hex_color($cat_color);

            if (!$cat_color) {
                $cat_color = "#6B4EFF";
            }

            $image_url = "";

            if (is_array($premiere_image)) {
                $image_url = $premiere_image["url"] ?? "";
            } elseif (is_numeric($premiere_image)) {
                $image_url = wp_get_attachment_image_url($premiere_image, "large");
            } elseif ($premiere_image) {
                $image_url = $premiere_image;
            }

        ?>

        <article class="container pb-15" style="--cat-color: <?php echo esc_attr($cat_color); ?>">

            <div class="flex mb-5 font-semibold md:items-center md:flex-row flex-col">
                <div>
                    <a href="<?php echo esc_url(home_url('/')); ?>" class="group relative isolate inline-block rounded-sm font-semibold text-dark md:px-2 py-1 transition-colors duration-300 hover:text-white">
                        <span class="absolute inset-0 z-[-1] origin-left scale-x-0 rounded-sm bg-orange-flash transition-transform duration-300 ease-out group-hover:scale-x-100"></span>
                        Accueil
                    </a>
                    <span class="md:ml-1">></span>
                </div>

                <div>
                    <a href="<?php echo esc_url(home_url('/actualite/')); ?>" class="group relative isolate inline-block rounded-sm font-semibold text-dark md:px-2 py-1 transition-colors duration-300 hover:text-white">
                        <span class="absolute inset-0 z-[-1] origin-left scale-x-0 rounded-sm bg-orange-flash transition-transform duration-300 ease-out group-hover:scale-x-100"></span>
                        Actualités
                    </a>
                    <span class="md:ml-1">></span>
                </div>

                <span class="text-dark font-semibold relative ">
                    <span class="md:px-2 py-1"><?php echo esc_html(wp_trim_words(get_the_title(), 3, '...')); ?></span>
                    
                </span>
            </div>

            <span class="inline-block bg-(--cat-color) text-white px-4 py-1 rounded-full text-sm uppercase font-semibold mb-5">
                <?php echo esc_html(implode(", ", $actu_categories)); ?>
            </span>

            <h1 class="text-2xl md:text-4xl lg:text-5xl font-bold leading-tight mb-8 max-w-4xl">
                <?php the_title(); ?>
            </h1>

            <?php if ($image_url): ?>
                <img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr(get_the_title()); ?>" class="w-full max-h-[25vh] md:max-h-[40vh] lg:max-h-[50vh] object-cover rounded-md mb-10">
            <?php endif; ?>

            <div class="lg:w-2/3 w-full text-neutral-600 mt-1">
                <?php the_content(); ?>
            </div>

        </article>

    <?php endwhile; ?>

</section>

<?php get_footer(); ?>
