<?php
/**
 * Title: Hero con pulsante
 * Slug: mio-tema/hero
 * Categories: featured
 * Description: Titolo, sottotitolo e pulsante su fondo azzurro chiaro.
 */
?>
<!-- wp:group {"align":"full","backgroundColor":"chiaro","className":"py-16","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull py-16 has-chiaro-background-color has-background">
  <!-- wp:heading {"level":1,"fontSize":"titolo"} -->
  <h1 class="wp-block-heading has-titolo-font-size">Il titolo della pagina</h1>
  <!-- /wp:heading -->
  <!-- wp:paragraph {"fontSize":"grande"} -->
  <p class="has-grande-font-size">Una frase che spiega cosa trova qui chi arriva.</p>
  <!-- /wp:paragraph -->
  <!-- wp:buttons -->
  <div class="wp-block-buttons">
    <!-- wp:button {"backgroundColor":"primario","textColor":"sfondo"} -->
    <div class="wp-block-button"><a class="wp-block-button__link has-sfondo-color has-primario-background-color has-text-color has-background wp-element-button">Contattaci</a></div>
    <!-- /wp:button -->
  </div>
  <!-- /wp:buttons -->
</div>
<!-- /wp:group -->
