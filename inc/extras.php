<?php
if (!defined('ABSPATH')) {
   exit; // Exit if accessed directly.
}

add_theme_support('align-wide');

add_action('admin_head', 'admin_styles');
function admin_styles()
{
   echo '<style>
    .wp-block {max-width: 1280px;}
    .wp-block[data-align="wide"] {max-width: 1280px;}
    </style>';
}

// Only admin can upload SVGs
add_filter(
   'upload_mimes',
   function ($upload_mimes) {
      if (!current_user_can('administrator')) {
         return $upload_mimes;
      }
      $upload_mimes['svg']  = 'image/svg+xml';
      $upload_mimes['svgz'] = 'image/svg+xml';
      return $upload_mimes;
   }
);

// SVG files support
add_filter(
   'wp_check_filetype_and_ext',
   function ($wp_check_filetype_and_ext, $file, $filename, $mimes, $real_mime) {
      if (!$wp_check_filetype_and_ext['type']) {
         $check_filetype  = wp_check_filetype($filename, $mimes);
         $ext             = $check_filetype['ext'];
         $type            = $check_filetype['type'];
         $proper_filename = $filename;
         if ($type && 0 === strpos($type, 'image/') && 'svg' !== $ext) {
            $ext  = false;
            $type = false;
         }
         $wp_check_filetype_and_ext = compact('ext', 'type', 'proper_filename');
      }
      return $wp_check_filetype_and_ext;
   },
   10,
   5
);

// Images custom sizes
if (function_exists('add_image_size')) {
   add_image_size('fhd', 1920, 1920, false);
   add_image_size('hero-image', 0, 550, false);
}

function my_excerpt_length($length)
{
   return 8;
}
add_filter('excerpt_length', 'my_excerpt_length');

// Ajax register - moved to scripts.php for better organization
function add_ajax_data()
{
   wp_localize_script('jquery', 'ajax_data', array(
      'ajax_url' => admin_url('admin-ajax.php'),
      'ajax_nonce' => wp_create_nonce('secure_nonce_name')
   ));
}
add_action('wp_enqueue_scripts', 'add_ajax_data');
