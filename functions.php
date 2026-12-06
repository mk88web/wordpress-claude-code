<?php
// Carica style.css anche sul sito (nei temi a blocchi non è automatico)
add_action( 'wp_enqueue_scripts', function () {
    wp_enqueue_style(
        'mio-tema',
        get_stylesheet_uri(),
        [],
        wp_get_theme()->get( 'Version' )
    );
} );
