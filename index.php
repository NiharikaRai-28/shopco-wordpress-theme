<?php
/**
 * Main fallback template file for SHOP.CO Mobile Theme
 *
 * @package SHOP.CO Mobile Theme
 */

get_header();
?>

<main id="primary" class="site-main">
    <?php if (is_front_page()) : ?>
        <?php get_template_part('template-parts/hero'); ?>
        <?php get_template_part('template-parts/brands'); ?>
        <?php get_template_part('template-parts/new-arrivals'); ?>
    <?php else : ?>
        <div style="padding: 40px 16px; text-align: center;">
            <?php if (have_posts()) : ?>
                <?php while (have_posts()) : the_post(); ?>
                    <h1><?php the_title(); ?></h1>
                    <div><?php the_content(); ?></div>
                <?php endwhile; ?>
            <?php else : ?>
                <h1>Page Not Found</h1>
                <p>Sorry, no content was found.</p>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</main>

<?php
get_footer();
