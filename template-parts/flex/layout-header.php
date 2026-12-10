<?php
/**
 * Header layout.
 * ACF fields: branding (text), navigation (repeater of link arrays).
 */
$branding = get_sub_field('branding') ?: get_bloginfo('name');
$page_title = get_the_title();
$show_legal_heading = is_page() && in_array($page_title, ['Impressum', 'Privacy Policy'], true);
?>
<header class="module-header">
  <a class="module-header__branding" href="<?php echo esc_url(home_url('/')); ?>">
    <?php echo esc_html($branding); ?>
  </a>

  <?php if (have_rows('navigation')) : ?>
    <nav class="module-header__navigation" aria-label="<?php esc_attr_e('Header navigation', 'textdomaintomodify'); ?>">
      <?php while (have_rows('navigation')) : the_row(); ?>
        <?php
        $link = get_sub_field('link');
        $url = is_array($link) && !empty($link['url']) ? $link['url'] : '';
        $title = is_array($link) && !empty($link['title']) ? $link['title'] : '';
        $target = is_array($link) && !empty($link['target']) ? $link['target'] : '_self';
        $rel = '_blank' === $target ? 'noopener noreferrer' : '';
        ?>
        <?php if ($url && $title) : ?>
          <a href="<?php echo esc_url($url); ?>"
             target="<?php echo esc_attr($target); ?>"
             rel="<?php echo esc_attr($rel); ?>">
            <?php echo esc_html($title); ?>
          </a>
        <?php endif; ?>
      <?php endwhile; ?>
    </nav>
  <?php endif; ?>
</header>

<?php if ($show_legal_heading) : ?>
  <div class="module-header__legal-heading">
    <p class="module-header__legal-label"><?php echo esc_html__('Legal', 'textdomaintomodify'); ?></p>
    <h1 class="module-header__legal-title"><?php echo esc_html($page_title); ?></h1>
  </div>
<?php endif; ?>
