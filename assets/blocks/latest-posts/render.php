<?php
if (!defined('ABSPATH')) {
   exit; // Exit if accessed directly.
}

$title = isset($attributes['title']) ? sanitize_text_field($attributes['title']) : __('Latest Posts', 'codeck');
$subtitle = isset($attributes['subtitle']) ? sanitize_text_field($attributes['subtitle']) : '';
$buttonText = isset($attributes['buttonText']) ? sanitize_text_field($attributes['buttonText']) : __('View all posts', 'codeck');
$buttonURL = isset($attributes['buttonUrl']) ? esc_url_raw($attributes['buttonUrl']) : '/blog';
$order = in_array($attributes['order'] ?? 'DESC', ['ASC', 'DESC']) ? $attributes['order'] : 'DESC';

$recentPosts = get_posts([
   'numberposts' => 4,
   'post_status' => 'publish',
   'orderby' => 'date',
   'order' => $order,
]);

if (empty($recentPosts)) {
   return '<p>' . __('No posts found.', 'codeck') . '</p>';
}
?>
<section class="latest-posts-block">
   <div class="latest-posts-block__header">
      <div>
         <?php if (!empty($subtitle)) : ?>
            <p><?php echo esc_html($subtitle); ?></p>
         <?php endif; ?>
         <h2><?php echo esc_html($title); ?></h2>
      </div>
      <a class="latest-posts-button" href="<?php echo esc_url(home_url($buttonURL)); ?>">
         <?php echo esc_html($buttonText); ?>
         <img src="<?php echo esc_url(CDK_THEME_URL . 'assets/img/link-decor.svg'); ?>" alt="">
      </a>
   </div>
   <div class="latest-posts-block__content">
      <?php
      $i = 0;
      foreach ($recentPosts as $post) :
         setup_postdata($post);
      ?>
         <a href="<?php echo esc_url(get_permalink($post)); ?>" class="latest-posts-block__post">
            <div class="latest-posts-block__post--thumb latest-posts-block__post--thumb-<?php echo esc_attr($i); ?>">
               <?php echo get_the_post_thumbnail($post, 'medium'); ?>
            </div>
            <div class="latest-posts-block__post--content">
               <?php if ($i === 0): ?>
                  <h4><img src="<?php echo esc_url(CDK_THEME_URL . 'assets/img/star-ico.svg'); ?>" alt=""><?php esc_html_e('Featured post', 'codeck'); ?></h4>
               <?php endif; ?>
               <h3><?php echo esc_html(get_the_title($post)); ?></h3>
               <p><?php echo esc_html(get_the_excerpt($post)); ?></p>
               <button><?php esc_html_e('Read More', 'codeck'); ?></button>
            </div>
         </a>
      <?php
         $i++;
      endforeach;
      wp_reset_postdata();
      ?>
   </div>
</section>