<?php
/**
 * Page title layout (z. B. für Impressum / Privacy).
 * Gleiche Optik wie der Artist-Header, aber ohne Bild.
 * ACF fields: eyebrow, title.
 */
$eyebrow = get_sub_field('eyebrow') ?: 'LEGAL';
$title   = get_sub_field('title') ?: get_the_title();
?>
<header class="module-page-title">
  <p class="module-page-title__eyebrow"><?php echo esc_html($eyebrow); ?></p>
  <h1 class="module-page-title__title"><?php echo esc_html($title); ?></h1>
</header>
