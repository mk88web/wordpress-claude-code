<?php
/**
 * Title: Tre vantaggi con icone
 * Slug: mio-tema/vantaggi
 * Categories: featured
 * Description: Tre colonne con icona Lucide, titolo e testo, impaginate con le classi di Tailwind.
 */

$vantaggi = [
    [ 'zap', 'Veloce', 'Un tema leggero: solo il CSS che usi davvero, generato da Tailwind.' ],
    [ 'shield-check', 'Controllato', 'Ogni modifica passa dai controlli prima di arrivare sul server.' ],
    [ 'sparkles', 'Su misura', 'Colori e font restano quelli del brand, scelti in theme.json.' ],
];
?>
<!-- wp:group {"align":"wide","className":"py-16","layout":{"type":"constrained","contentSize":"1200px"}} -->
<div class="wp-block-group alignwide py-16">
  <!-- wp:columns {"className":"gap-8"} -->
  <div class="wp-block-columns gap-8">
    <?php foreach ( $vantaggi as [ $icona, $titolo, $testo ] ) : ?>
    <!-- wp:column {"className":"rounded-2xl bg-chiaro p-8"} -->
    <div class="wp-block-column rounded-2xl bg-chiaro p-8">
      <!-- wp:html -->
      <div class="mb-4 text-primario"><?php echo mio_tema_icona( $icona, 'size-8' ); ?></div>
      <!-- /wp:html -->
      <!-- wp:heading {"level":3,"className":"text-xl font-semibold"} -->
      <h3 class="wp-block-heading text-xl font-semibold"><?php echo esc_html( $titolo ); ?></h3>
      <!-- /wp:heading -->
      <!-- wp:paragraph -->
      <p><?php echo esc_html( $testo ); ?></p>
      <!-- /wp:paragraph -->
    </div>
    <!-- /wp:column -->
    <?php endforeach; ?>
  </div>
  <!-- /wp:columns -->
</div>
<!-- /wp:group -->
