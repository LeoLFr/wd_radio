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

<section class="relative w-full h-[70vh] overflow-hidden">

    <div class="absolute inset-0 overflow-hidden h-800 z-0">

        <?php foreach ($images as $image): ?>
            <?php if ($image): ?>

                <div class="slide-JS absolute inset-0">
                    <img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt']); ?>" class="w-full h-[90vh] xl:h-[80vh] object-cover">
                </div>

            <?php endif; ?>
        <?php endforeach; ?>

    </div>

    <div class="absolute inset-0 z-20 bg-gradient-to-t from-(--color-purple-dark)/30 to-white/0 pointer-events-none"></div>
    <div class="absolute inset-0 z-10 bg-black/40 pointer-events-none"></div>



    <div class="relative z-20 h-[70vh] flex flex-col container mt-[10vh] text-shadow-lg">




        <div class="text-white uppercase flex-col w-full whitespace-nowrap pt-10 hidden lg:block">
            <div class="flex w-max texte-defilement">
                <h1 class="text-[230px] pr-30 leading-none font-semibold">
                    Radio Communautaire
                </h1>

                <h1 class="text-[230px] pr-30 leading-none font-semibold">
                    Radio Communautaire
                </h1>
            </div>
        </div>

        <h1 class="text-white text-[150px] leading-none font-semibold block lg:hidden uppercase text-center">
            <div>
                <div>Radio</div>
                <div class="text-[51px] pt-3 lg:pt-0">Communautaire</div>
            </div>
        </h1>

        <div class="lg:grid lg:grid-cols-4">
            <h1 class="text-white text-center lg:text-start text-[61px] lg:text-[110px] uppercase mt-0 lg:mt-4 font-semibold col-span-2">de la Matanie</h1>
            <div class="w-5/6 ml-10 col-span-1">
                <p class="text-white mt-20">
                    <?php bloginfo('description'); ?>
                </p>
            </div>
            <div class="col-span-1 ml-10 w-5/6">
                <p class="text-white mt-20">
                    L'initiative est portée par une équipe engagée et expérimentée, soutenue par l'implication de
                    ses membres.
                </p>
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


$nosfrequences = get_field("nos-frequences");

$title_frequences = $nosfrequences["title-frequences"] ?? "";
$num_frequences = $nosfrequences["num-frequences"] ?? "";

$utilitaires = get_field("utilitaires");
$title_utilitaires = $utilitaires["title-utilitaires"] ?? "";
?>

<article>
    <?php if (!empty($accueilpub1)) : ?>
        <img src="<?php echo esc_url($accueilpub1["url"] ?? $accueilpub1); ?>" alt="" class="w-full object-cover">
    <?php endif; ?>

    <?php if (!empty($accueilpub2)) : ?>
        <img src="<?php echo esc_url($accueilpub2["url"] ?? $accueilpub2); ?>" alt="" class="w-full object-cover">
    <?php endif; ?>


</article>

<section class="bg-(--color-purple) text-white">
    <div class="p-20">
        <h3 class="text-3xl font-semibold"><?php echo esc_html($title_frequences); ?></h3>
        <p class="text-center text-6xl font-bold m-50"><?php echo esc_html($num_frequences); ?></p>
    </div>
</section>

<article>
    <div class="flex">
        <div class="w-1/3">
            <?php if (!empty($accueilpub3)) : ?>
                <img src="<?php echo esc_url($accueilpub3["url"] ?? $accueilpub3); ?>" alt="" class="w-full object-cover">
            <?php endif; ?>
        </div>

        <div class="w-1/3">
            <?php if (!empty($accueilpub4)) : ?>
                <img src="<?php echo esc_url($accueilpub4["url"] ?? $accueilpub4); ?>" alt="" class="w-full object-cover">
            <?php endif; ?>
        </div>

        <div class="w-1/3">
            <?php if (!empty($accueilpub5)) : ?>
                <img src="<?php echo esc_url($accueilpub5["url"] ?? $accueilpub5); ?>" alt="" class="w-full object-cover">
            <?php endif; ?>
        </div>
    </div>
</article>

<section class="bg-[#FDBE00]">
    <div class="container py-20">

        <h3 class="text-3xl font-semibold mb-20"><?php echo esc_html($title_utilitaires); ?></h3>

        <div class="grid grid-cols-4 gap-5">

            <div class="w-full bg-amber-100 p-2 rounded-md border-3 border-b-7 border-r-7">
                <span>Info 1</span>
            </div>

            <div class="w-full bg-amber-100 p-2 rounded-md border-3 border-b-7 border-r-7">
                <span>Info 2</span>
            </div>

            <div class="">

                <div class="flex flex-col gap-10 items-center justify-center bg-amber-100 p-2 w-full aspect-square rounded-md border-3 border-b-7 border-r-7">
                    <p id="meteo-emoji" class="text-6xl"></p>
                    <div class="flex flex-col gap-2 items-center justify-center">
                        <p id="meteo-temp" class="text-3xl font-semibold">Chargement...</p>
                        <p id="meteo-texte" class=""></p>
                    </div>

                </div>
            </div>

            <div class="">
                <div class="flex flex-col gap-10 items-center justify-center bg-amber-100 p-2 w-full aspect-square rounded-md border-3 border-b-7 border-r-7">
                    <p class="text-6xl">💨</p>
                    <div class="flex flex-col gap-2 items-center justify-center">
                        <p class="text-3xl font-semibold" id="meteo-vent"></p>
                        <h4>Vent</h4>
                    </div>
                </div>

            </div>
        </div>
        <div class="grid grid-cols-3 gap-5 mx-50 whitespace-nowrap">
            <a class="text-xl color border-3 rounded-xl rounded-tl-none bg-[#FF8600] p-2 mx-30 my-10 text-center border-b-9 border-r-9" href="./etat-des-routes">VOIR PLUS</a>

        </div>

    </div>
</section>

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

<?php get_footer(); ?>