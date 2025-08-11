<?php
if (!defined('ABSPATH')) {
   exit; // Exit if accessed directly.
}

add_theme_support('editor-styles');

function cdk_register_block()
{
   $block_path = CDK_THEME_DIR . 'assets/blocks/latest-posts';

   if (file_exists($block_path . '/block.json')) {
      register_block_type($block_path);
   }
}
add_action('init', 'cdk_register_block');

add_filter('allowed_block_types_all', function ($allowed_blocks, $editor_context) {
   if (!empty($editor_context->post) && $editor_context->post->post_type === 'page') {
      return [
         'codeck/latest-posts',
      ];
   }

   return $allowed_blocks;
}, 10, 2);
