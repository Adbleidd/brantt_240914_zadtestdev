<?php

/**
 * Template Name: Patterns Demo
 * 
 * This template demonstrates the available block patterns
 * for the Codeck theme.
 *
 * @package Codeck
 */

if (!defined('ABSPATH')) {
   exit; // Exit if accessed directly.
}

get_header(); ?>

<main id="main" class="site-main">
   <div class="container">
      <header class="page-header">
         <h1 class="page-title"><?php the_title(); ?></h1>
         <p class="page-description">Explore the available block patterns for the Codeck theme</p>
      </header>

      <div class="patterns-demo">
         <section class="demo-section">
            <h2>Latest Posts Section Pattern</h2>
            <p>This is the standard latest posts section pattern that displays your latest posts with customizable title, subtitle, and button.</p>
            <!-- wp:group {"className":"latest-posts-section","layout":{"type":"constrained"}} -->
            <div class="wp-block-group latest-posts-section">
               <!-- wp:codeck/latest-posts {"title":"Latest News & Updates","subtitle":"Stay informed with our latest content","buttonText":"View All Posts","buttonUrl":"/blog","order":"DESC"} /-->
            </div>
            <!-- /wp:group -->
         </section>
      </div>
   </div>
</main>

<style>
   .patterns-demo {
      max-width: 1200px;
      margin: 0 auto;
      padding: 40px 20px;
   }

   .demo-section {
      margin-bottom: 80px;
      padding: 40px 0;
      border-bottom: 1px solid #eee;
   }

   .demo-section:last-child {
      border-bottom: none;
   }

   .demo-section h2 {
      font-size: 2rem;
      margin-bottom: 20px;
      color: #333;
   }

   .demo-section p {
      font-size: 1.1rem;
      color: #666;
      margin-bottom: 30px;
   }

   .page-header {
      text-align: center;
      padding: 60px 20px;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
      margin-bottom: 40px;
   }

   .page-title {
      font-size: 3rem;
      margin-bottom: 20px;
   }

   .page-description {
      font-size: 1.2rem;
      opacity: 0.9;
   }
</style>

<?php get_footer(); ?>