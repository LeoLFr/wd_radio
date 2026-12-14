<?php

add_action('wp_enqueue_scripts', function () {
    wp_enqueue_script('turbo', 'https://cdn.jsdelivr.net/npm/@hotwired/turbo@8.0.13/dist/turbo.es2017-umd.js', [], null, false);
});

add_filter('script_loader_tag', function ($balise) {
    return str_replace('<script ', '<script data-turbo-eval="false" ', $balise);
});

add_action('wp_head', function () {
    ?>
    <meta name="turbo-cache-control" content="no-cache">
    <script>
    let premierePage = true;

    document.addEventListener('turbo:load', () => {
        if (premierePage) {
        premierePage = false;
        return;
        }
        document.dispatchEvent(new Event('DOMContentLoaded'));
        window.ScrollTrigger?.refresh();
    });

    document.addEventListener('turbo:before-render', () => {
        window.ScrollTrigger?.getAll().forEach((trigger) => trigger.kill());
    });

    document.addEventListener('turbo:click', (e) => {
        if (e.detail.url.includes('/wp-')) e.preventDefault();
    });
    </script>
    <?php
}, 20);