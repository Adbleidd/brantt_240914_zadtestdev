<?php
if (!defined('ABSPATH')) {
   exit; // Exit if accessed directly.
}

function load_scripts()
{
   $theme_version = wp_get_theme()->get('Version');

   wp_enqueue_script(
      'codeck',
      CDK_THEME_URL . 'build/main.js',
      ['jquery'],
      $theme_version,
      true
   );
}
add_action('wp_enqueue_scripts', 'load_scripts');
