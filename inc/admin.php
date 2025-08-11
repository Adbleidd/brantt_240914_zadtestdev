<?php
if (!defined('ABSPATH')) {
   exit; // Exit if accessed directly.
}

// Disable file editors
function disable_theme_action()
{
   define('DISALLOW_FILE_EDIT', TRUE);
}
add_action('init', 'disable_theme_action');

/* Disable WordPress Admin Bar for all users */
add_filter('show_admin_bar', '__return_false');

/* Style wordpress login page */
function login_page_styles()
{
   $logo_url = CDK_THEME_URL . 'assets/img/logo.svg';
   echo '<style type="text/css">
        .login {
            background: #1D1D1D;
        }
        .login #backtoblog a, .login #nav a {
            color: #ffffff;
        }
        .login h1 a { 
            background-image: url(' . esc_url($logo_url) . ');
            background-size: contain;
            background-position: center;
            width: 90%;
        }
        .login .dashicons-translation:before {
            color: #ffffff;
        }
        .login.wp-core-ui .button.button-large {
            background: #1D1D1D;
            border: 1px solid #ffffff;
        }
        .login form {
            padding: 26px 0 34px;
            background: #1D1D1D;
            border: none;
        }
        .login label {
            color: #ffffff;
        }
        .login #language-switcher {
            display: none;
        }	
        .dashicons-visibility:before {
            color: #B02A38;
        }
        .login #backtoblog a:hover, .login #nav a:hover, .login h1 a:hover {
            color: #B02A38;
        }
	</style>';
}
add_action('login_head', 'login_page_styles');

// Add theme support for various features
function codeck_theme_setup()
{
   // Add theme support for post thumbnails
   add_theme_support('post-thumbnails');

   // Add theme support for HTML5 markup
   add_theme_support('html5', array(
      'search-form',
      'comment-form',
      'comment-list',
      'gallery',
      'caption',
      'style',
      'script'
   ));

   // Add theme support for custom logo
   add_theme_support('custom-logo', array(
      'height'      => 100,
      'width'       => 400,
      'flex-height' => true,
      'flex-width'  => true,
   ));
}
add_action('after_setup_theme', 'codeck_theme_setup');
