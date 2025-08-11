<?php

/**
 * Block Patterns
 *
 * @package Codeck
 */

if (!defined('ABSPATH')) {
   exit; // Exit if accessed directly.
}

/**
 * Register block patterns
 */
function codeck_register_block_patterns()
{
   // Latest Posts Section Pattern
   register_block_pattern(
      'codeck/latest-posts-section',
      array(
         'title'       => __('Latest Posts Section', 'codeck'),
         'description' => __('A complete section displaying the latest posts with customizable title, subtitle, and button.', 'codeck'),
         'categories'  => array('featured', 'text', 'query'),
         'keywords'    => array('posts', 'latest', 'news', 'blog', 'articles'),
         'content'     => '<!-- wp:group {"className":"latest-posts-section","layout":{"type":"constrained"}} -->
<div class="wp-block-group latest-posts-section">
    <!-- wp:codeck/latest-posts {"title":"Latest News & Updates","subtitle":"Stay informed with our latest content","buttonText":"View All Posts","buttonUrl":"/blog","order":"DESC"} /-->
</div>
<!-- /wp:group -->',
         'viewportWidth' => 1200,
      )
   );
}
add_action('init', 'codeck_register_block_patterns');

/**
 * Register block pattern category
 */
function codeck_register_block_pattern_category()
{
   register_block_pattern_category(
      'codeck-patterns',
      array('label' => __('Codeck Patterns', 'codeck'))
   );
}
add_action('init', 'codeck_register_block_pattern_category');
