<?php
// Carica style.css e il CSS di Tailwind sul sito (nei temi a blocchi non è automatico)
add_action( 'wp_enqueue_scripts', function () {
    $versione = wp_get_theme()->get( 'Version' );
    wp_enqueue_style( 'mio-tema', get_stylesheet_uri(), [], $versione );
    wp_enqueue_style(
        'mio-tema-tailwind',
        get_theme_file_uri( 'assets/css/tailwind.css' ),
        [ 'mio-tema' ],
        $versione
    );
} );

// Le stesse classi di Tailwind anche dentro l'editor
add_action( 'after_setup_theme', function () {
    add_editor_style( 'assets/css/tailwind.css' );
} );

// Icone Lucide: mio_tema_icona( 'check' ) restituisce l'SVG di assets/icons/check.svg
function mio_tema_icona( string $nome, string $classi = 'size-6' ): string {
    $file = get_theme_file_path( 'assets/icons/' . sanitize_file_name( $nome ) . '.svg' );
    if ( ! is_readable( $file ) ) {
        return '';
    }
    $svg = preg_replace( '/\sclass="[^"]*"/', '', file_get_contents( $file ), 1 );
    return str_replace( '<svg', '<svg aria-hidden="true" class="' . esc_attr( $classi ) . '"', $svg );
}
