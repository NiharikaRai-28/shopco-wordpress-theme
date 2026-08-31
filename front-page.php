<?php
/**
 * Template Name: Custom Mobile Homepage
 * Homepage template displaying Announcement Bar, Header, Hero, Brands, and New Arrivals
 *
 * @package SHOP.CO Mobile Theme
 */

get_header();
?>

<main id="primary" class="site-main">

    <!-- 3. Hero Banner Section -->
    <?php get_template_part('template-parts/hero'); ?>

    <!-- 4. Brand Logos Section -->
    <?php get_template_part('template-parts/brands'); ?>

    <!-- 5. New Arrivals Section -->
    <?php get_template_part('template-parts/new-arrivals'); ?>

</main>

<?php
get_footer();
