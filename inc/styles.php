<?php
if (!defined('ABSPATH')) {
   exit; // Exit if accessed directly.
}

function load_styles()
{
   $theme_version = wp_get_theme()->get('Version');

   wp_enqueue_style(
      'codeck',
      get_template_directory_uri() . '/build/main.css',
      [],
      $theme_version
   );

   wp_enqueue_style(
      'style',
      CDK_THEME_URL . 'style.css',
      array('codeck'),
      $theme_version
   );
}
add_action('wp_enqueue_scripts', 'load_styles');

function add_ajax_url()
{
   wp_localize_script('jquery', 'ajax_data', array(
      'ajaxurl' => admin_url('admin-ajax.php')
   ));
}
add_action('wp_enqueue_scripts', 'add_ajax_url');
