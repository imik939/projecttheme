<?php
/**
 * Footer layout.
 * ACF fields: impressum_link (link), privacy_link (link).
 */
$current_page_id = (int) get_queried_object_id();
$links = [
  [
    'link' => get_sub_field('impressum_link'),
    'fallback_label' => __('Impressum', 'textdomaintomodify'),
  ],
  [
    'link' => get_sub_field('privacy_link'),
    'fallback_label' => __('Privacy', 'textdomaintomodify'),
  ],
];

$links = array_filter($links, static function ($item) {
  return is_array($item['link']) && !empty($item['link']['url']);
});

if (!$links) {
  return;
}
?>
<footer class="module-footer">
  <hr class="module-footer__divider">
  <nav class="module-footer__links" aria-label="<?php esc_attr_e('Legal links', 'textdomaintomodify'); ?>">
    <?php foreach ($links as $item) : ?>
      <?php
      $link = $item['link'];
      $url = $link['url'];
      $title = !empty($link['title']) ? $link['title'] : $item['fallback_label'];
      $target = !empty($link['target']) ? $link['target'] : '_self';
      $rel = '_blank' === $target ? 'noopener noreferrer' : '';
      $linked_page_id = url_to_postid($url);
      $is_current = $current_page_id && $linked_page_id && $current_page_id === $linked_page_id;
      ?>
      <?php if ($is_current) : ?>
        <span class="module-footer__link module-footer__link--current" aria-current="page">
          <?php echo esc_html($title); ?>
        </span>
      <?php else : ?>
        <a class="module-footer__link"
           href="<?php echo esc_url($url); ?>"
           target="<?php echo esc_attr($target); ?>"
           rel="<?php echo esc_attr($rel); ?>">
          <?php echo esc_html($title); ?>
        </a>
      <?php endif; ?>
    <?php endforeach; ?>
  </nav>
</footer>
