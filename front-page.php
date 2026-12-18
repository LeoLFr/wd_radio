<?php get_header(); ?>

<?php
$carrousel = get_field("carrousel");

$images = [
    $carrousel["image_1"] ?? null,
    $carrousel["image_2"] ?? null,
    $carrousel["image_3"] ?? null,
    $carrousel["image_4"] ?? null,
    $carrousel["image_5"] ?? null,
];

?>


<?php
$logos_partenaires = get_field("logos-partenaires");
?>



<section class="relative w-full h-[92vh]">

    <div class="absolute inset-0 h-screen w-full z-0 overflow-hidden">

        <?php foreach ($images as $image): ?>
            <?php if ($image): ?>

                <div class="slide-JS absolute inset-0">
                    <img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt']); ?>" class="w-full h-screen object-cover">
                </div>

            <?php endif; ?>
        <?php endforeach; ?>

    </div>

    <div class="absolute inset-0 z-20 bg-gradient-to-t from-(--color-purple-dark)/20 to-white/0 pointer-events-none"></div>
    <div class="absolute inset-0 z-10 bg-black/50 pointer-events-none"></div>

    <div class="relative z-20 h-[92vh] flex flex-col justify-between">

        <!-- <div class="lg:grid lg:grid-cols-4 mt-[15vh] gap-10">
            <div class="col-start-3">
                <p class="text-white mt-20">
                    <?php bloginfo('description'); ?>
                </p>
            </div>

            <div class="col-start-4">
                <p class="text-white mt-20">
                    L'initiative est portée par une équipe engagée et expérimentée, soutenue par l'implication de
                    ses membres.
                </p>
            </div>

        </div> -->

        <div></div>

        <div class="text-white uppercase flex-col w-full pt-10 lg:overflow-hidden overflow-clip container">
            <div class="grid grid-cols-4 gap-10">
                <h1 class="text-white text-5xl uppercase font-semibold col-start-1 lg:-mb-8  lg:block hidden col-span-4">de la Matanie</h1>
            </div>

            <div class="md:flex w-max texte-defilement lg:mb-0 mb-5 hidden">
                <h1 class="lg:text-[300px] md:text-[150px] text-8xl md:pr-25 pr-15 leading-none">
                    Radio Communautaire
                </h1>

                <h1 class="lg:text-[300px] md:text-[150px] text-8xl md:pr-25 pr-15 leading-none">
                    Radio Communautaire
                </h1>
            </div>

            <div class="md:hidden block mb-5">
                <h1 class="text-5xl uppercase font-semibold leading-10">Radio Communautaire</h1>
                <h1 class="text-white text-5xl uppercase font-semibold lg:hidden block -mt-1">de la Matanie</h1>
            </div>
        </div>

    </div>

</section>

<?php
$accueilpub1 = get_field("accueil-pub1-728x90");
$accueilpub2 = get_field("accueil-pub2-728x90");
$accueilpub3 = get_field("accueil-pub3-300x250");
$accueilpub4 = get_field("accueil-pub4-300x250");
$accueilpub5 = get_field("accueil-pub5-300x250");


// $nosfrequences = get_field("nos-frequences");

// $title_frequences = $nosfrequences["title-frequences"] ?? "";
// $num_frequences = $nosfrequences["num-frequences"] ?? "";

$utilitaires = get_field("utilitaires");
$title_utilitaires = $utilitaires["title-utilitaires"] ?? "";
?>

<section class="relative z-10 bg-dark min-h-[8vh] text-beige items-center uppercase flex">
    <div class="flex flex-col md:flex-row container justify-between items-center gap-3 py-4 w-full">

        <span>Défile vers le bas ▼</span>

        <span>581-232-7434</span>

        <span>radiolamatanie@gmail.com</span>

    </div>
</section>

<article>
    <?php if (!empty($accueilpub1)) : ?>
        <img src="<?php echo esc_url($accueilpub1["url"] ?? $accueilpub1); ?>" alt="" class="w-full object-cover fade-in">
    <?php endif; ?>

    <?php if (!empty($accueilpub2)) : ?>
        <img src="<?php echo esc_url($accueilpub2["url"] ?? $accueilpub2); ?>" alt="" class="w-full object-cover fade-in">
    <?php endif; ?>
</article>

<?php if (!empty($logos_partenaires)) : ?>


    <!-- Carrousel de logos partenaires -->

    <section class="bg-beige py-16 overflow-hidden">


        <div class="overflow-hidden w-full">

            <div id="logos-carousel" class="flex w-max">

                <!-- groupe de logos 1 -->
                <div class="logos-group flex items-center shrink-0 gap-16 pr-16">

                    <?php foreach ($logos_partenaires as $partenaire) : ?>

                        <?php $logo = $partenaire["logo-partenaire"] ?? null; ?>

                        <?php if ($logo) : ?>

                            <div class="flex items-center justify-center shrink-0 w-40 h-24">

                                <img
                                    src="<?php echo esc_url($logo["url"]); ?>"
                                    alt="<?php echo esc_attr($logo["alt"]); ?>"
                                    class="max-w-full max-h-full object-contain">

                            </div>

                        <?php endif; ?>

                    <?php endforeach; ?>

                </div>

                <!-- groupe de logo 2 -->
                <div class="logos-group flex items-center shrink-0 gap-16 pr-16" aria-hidden="true">

                    <?php foreach ($logos_partenaires as $partenaire) : ?>

                        <?php $logo = $partenaire["logo-partenaire"] ?? null; ?>

                        <?php if ($logo) : ?>

                            <div class="flex items-center justify-center shrink-0 w-40 h-24">

                                <img
                                    src="<?php echo esc_url($logo["url"]); ?>"
                                    alt=""
                                    class="max-w-full max-h-full object-contain">

                            </div>

                        <?php endif; ?>

                    <?php endforeach; ?>
                    <!-- groupe de logo 3 -->
                    <div class="logos-group flex items-center shrink-0 gap-16 pr-16" aria-hidden="true">

                        <?php foreach ($logos_partenaires as $partenaire) : ?>

                            <?php $logo = $partenaire["logo-partenaire"] ?? null; ?>

                            <?php if ($logo) : ?>

                                <div class="flex items-center justify-center shrink-0 w-40 h-24">

                                    <img
                                        src="<?php echo esc_url($logo["url"]); ?>"
                                        alt=""
                                        class="max-w-full max-h-full object-contain">

                                </div>

                            <?php endif; ?>

                        <?php endforeach; ?>

                    </div>

                </div>

            </div>

    </section>

<?php endif; ?>

<?php

$args = [
    "post_type"      => "etatsdesroutes",
    "post_status"    => "publish",
    "posts_per_page" => 2,
    "orderby"        => "date",
    "order"          => "DESC"
];

$query = new WP_Query($args);

?>


<!-- SECTION MÉTÉO -->

<section class="py-20 bg-beige text-dark">

    <div class="container card-reveal">

        <h3 class="text-3xl font-semibold mb-10">
            Conditions météorologiques
        </h3>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            <!-- Température -->

            <div class="min-h-55 flex flex-col gap-6 items-center justify-center bg-purple text-beige rounded-md p-6">

                <div class="flex items-center gap-5">

                    <p id="meteo-emoji" class="text-6xl"></p>

                    <div class="flex flex-col gap-2 items-center justify-center text-center">

                        <p id="meteo-temp" class="text-3xl font-semibold">
                            Chargement...
                        </p>

                        <p id="meteo-texte"></p>

                    </div>

                </div>

            </div>

            <!-- Vent -->

            <div class="min-h-55 flex flex-col gap-6 items-center justify-center bg-purple text-beige rounded-md p-6">

                <div class="flex items-center gap-5">

                    <p class="text-6xl">💨</p>

                    <div class="flex flex-col gap-2 items-center justify-center text-center">

                        <p class="text-3xl font-semibold" id="meteo-vent">
                            --
                        </p>

                        <h4>Vent</h4>

                    </div>

                </div>

            </div>

            <!-- Marées -->

            <div class="min-h-55 flex flex-col gap-6 items-center justify-center bg-purple text-beige rounded-md p-6">

                <div class="flex items-center gap-5">

                    <p class="text-6xl">🌊</p>

                    <div class="flex flex-col gap-2 items-center justify-center text-center">

                        <p class="text-3xl font-semibold" id="maree-hauteur">
                            Chargement...
                        </p>

                        <h4>Hauteur prévue</h4>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>


<section class="pb-20 pt-10 bg-beige">
    <div class="container">

        <h3 class="text-3xl font-semibold mb-10">
            <?php echo esc_html($title_utilitaires); ?>
        </h3>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10">

            <?php if ($query->have_posts()) : ?>

                <?php while ($query->have_posts()) : $query->the_post(); ?>

                    <?php
                    $lieux = get_field("lieux");
                    $categories = get_field("categories");
                    ?>

                    <div class="w-full min-w-0">

                        <a href="<?php the_permalink(); ?>"
                            class="block w-full h-full bg-dark rounded-md hover:bg-orange-flash transition-all duration-300 group card-reveal">

                            <?php if (has_post_thumbnail()) : ?>

                                <div class="w-full relative overflow-hidden">

                                    <?php the_post_thumbnail('large', [
                                        'class' => 'block w-full h-90 object-cover rounded-t-md'
                                    ]); ?>

                                    <div class="absolute bg-dark text-beige bottom-0 left-0 px-4 py-1 rounded-tr-md group-hover:bg-orange-flash duration-300 transition-all

                                        after:content-['']
                                        after:absolute
                                        after:bottom-0
                                        after:-right-3
                                        after:w-3
                                        after:h-3
                                        after:rounded-bl-md
                                        after:shadow-[-3px_3px_0_0_var(--color-dark)]
                                        group-hover:after:shadow-[-3px_3px_0_0_var(--OrangeFlash)]
                                        after:transition-all after:duration-300

                                        before:content-['']
                                        before:absolute
                                        before:-top-3
                                        before:left-0
                                        before:w-3
                                        before:h-3
                                        before:rounded-bl-md
                                        before:shadow-[-3px_3px_0_0_var(--color-dark)]
                                        group-hover:before:shadow-[-3px_3px_0_0_var(--OrangeFlash)]
                                        before:transition-all before:duration-300">

                                        <span class="text-sm uppercase font-semibold text-beige transition-all duration-300">
                                            <?php echo esc_html(implode(', ', (array) $categories)); ?>
                                        </span>

                                    </div>

                                </div>

                            <?php endif; ?>

                            <div class="p-4 text-beige">

                                <p class="text-sm opacity-60 font-semibold mt-1 mb-2">
                                    <?php echo esc_html(implode(', ', (array) $lieux)); ?>
                                </p>

                                <p class="text-2xl font-semibold mb-5 mt-5 leading-tight">
                                    <?php the_title(); ?>
                                </p>

                                <p class="mb-5 opacity-80">
                                    <?php echo esc_html(wp_trim_words(get_the_excerpt(), 35, " [...]")); ?>
                                </p>

                            </div>

                        </a>

                    </div>

                <?php endwhile; ?>

                <?php wp_reset_postdata(); ?>

            <?php endif; ?>

        </div>

        <div class="mt-10">

            <a class="inline-block text-lg border-3 p-3 font-semibold shadow-[8px_8px_0px_#000] hover:shadow-[6px_6px_0px_#000] hover:bg-orange-flash hover:border-black hover:text-beige transition-all duration-150"
                href="./etatsdesroutes">

                VOIR PLUS D'ALERTES

            </a>

        </div>

    </div>
</section>


<article>
    <div class="flex p-2 gap-2 md:flex-row flex-col">
        <div class="md:w-1/3">
            <?php if (!empty($accueilpub3)) : ?>
                <img src="<?php echo esc_url($accueilpub3["url"] ?? $accueilpub3); ?>" alt="" class="w-full object-cover fade-in">
            <?php endif; ?>
        </div>

        <div class="md:w-1/3">
            <?php if (!empty($accueilpub4)) : ?>
                <img src="<?php echo esc_url($accueilpub4["url"] ?? $accueilpub4); ?>" alt="" class="w-full object-cover fade-in">
            <?php endif; ?>
        </div>

        <div class="md:w-1/3">
            <?php if (!empty($accueilpub5)) : ?>
                <img src="<?php echo esc_url($accueilpub5["url"] ?? $accueilpub5); ?>" alt="" class="w-full object-cover fade-in">
            <?php endif; ?>
        </div>
    </div>
</article>

<script>
    const descriptions = {
        0: ["Ciel dégagé", "☀️", "🌙"],
        1: ["Plutôt dégagé", "🌤️", "🌙"],
        2: ["Partiellement nuageux", "⛅", "☁️"],
        3: ["Couvert", "☁️"],
        45: ["Brouillard", "🌫️"],
        51: ["Bruine", "🌦️"],
        61: ["Pluie", "🌧️"],
        63: ["Pluie", "🌧️"],
        65: ["Pluie forte", "🌧️"],
        71: ["Neige", "🌨️"],
        73: ["Neige", "❄️"],
        75: ["Neige forte", "❄️"],
        80: ["Averses", "🌦️"],
        95: ["Orage", "⛈️"]
    };

    const url = "https://api.open-meteo.com/v1/forecast?latitude=48.8467&longitude=-67.5333&current=temperature_2m,wind_speed_10m,weather_code,is_day&timezone=America/Toronto";

    fetch(url)
        .then(function(reponse) {
            return reponse.json();
        })
        .then(function(data) {
            const meteo = data.current;

            const desc = descriptions[meteo.weather_code] || ["Météo indisponible", "❔"];

            let emoji = desc[1];

            if (meteo.is_day === 0 && desc[2]) {
                emoji = desc[2];
            }

            document.getElementById("meteo-emoji").textContent = emoji;
            document.getElementById("meteo-temp").textContent = Math.round(meteo.temperature_2m) + "°C";
            document.getElementById("meteo-texte").textContent = desc[0];
            document.getElementById("meteo-vent").textContent = Math.round(meteo.wind_speed_10m) + " km/h";
        })
        .catch(function() {
            document.getElementById("meteo-temp").textContent = "Météo indisponible";
        });
</script>



<script>
    // Carrousel
    function initLogosCarousel() {

        const carousel = document.querySelector("#logos-carousel");

        if (!carousel) return;

        const premierGroupe = carousel.querySelector(".logos-group");

        if (!premierGroupe) return;

        // pour attendre le chargement des image
        const images = carousel.querySelectorAll("img");

        Promise.all(
            Array.from(images).map(img => {
                if (img.complete) return Promise.resolve();

                return new Promise(resolve => {
                    img.addEventListener("load", resolve, {
                        once: true
                    });
                    img.addEventListener("error", resolve, {
                        once: true
                    });
                });
            })
        ).then(() => {

            const largeur = premierGroupe.offsetWidth;

            if (!largeur) return;

            gsap.to(carousel, {
                x: -largeur,
                duration: 30,
                ease: "none",
                repeat: -1
            });

        });
    }
    // fin Carrousel

    initLogosCarousel();

    const carousel = document.querySelector("#logos-carousel");

    if (carousel) {

        const largeur = carousel.scrollWidth;

        gsap.to(carousel, {
            x: -largeur,
            duration: 25,
            ease: "none",
            repeat: -1
        });

    }

    async function chargerMaree() {

        const affichage = document.getElementById("maree-hauteur");
        const api = "https://api-iwls.dfo-mpo.gc.ca/api/v1";

        try {

            // Station la plus proche de matane
            const reponseStation = await fetch(api + "/stations?code=02955");
            const stations = await reponseStation.json();

            if (!stations.length) throw new Error("Station introuvable");

            const station = stations[0];

            if (!station.timeSeries.some(s => s.code === "wlp")) {
                throw new Error("Prédictions indisponibles");
            }

            const maintenant = new Date();

            const debut = new Date(maintenant.getTime() - 60 * 60 * 1000);
            const fin = new Date(maintenant.getTime() + 60 * 60 * 1000);

            const params = new URLSearchParams({
                "time-series-code": "wlp",
                "from": debut.toISOString(),
                "to": fin.toISOString()
            });

            const reponse = await fetch(
                `${api}/stations/${station.id}/data?${params}`
            );

            if (!reponse.ok) throw new Error("Erreur API");

            const donnees = await reponse.json();

            if (!donnees.length) throw new Error("Aucune donnée");

            // Prédiction la plus proche
            const point = donnees.reduce((a, b) =>
                Math.abs(new Date(a.eventDate) - maintenant) <
                Math.abs(new Date(b.eventDate) - maintenant) ? a : b
            );

            affichage.textContent =
                Number(point.value).toFixed(2).replace(".", ",") + " m";

        } catch (erreur) {

            console.error("Erreur marées :", erreur);
            affichage.textContent = "--";

        }
    }

    chargerMaree();
</script>

<?php get_footer(); ?>