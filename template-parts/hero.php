<?php
/**
 * Template part for displaying the Mobile Hero Section
 *
 * @package SHOP.CO Mobile Theme
 */

// ACF Fields
$hero_heading     = function_exists('get_field') ? get_field('hero_heading') : '';
$hero_subheading  = function_exists('get_field') ? get_field('hero_subheading') : '';
$hero_button_text = function_exists('get_field') ? get_field('hero_button_text') : '';
$hero_button_link = function_exists('get_field') ? get_field('hero_button_link') : '';
$hero_image       = function_exists('get_field') ? get_field('hero_image') : null;

// Default Fallbacks matching Figma Design
if (empty($hero_heading)) {
    $hero_heading = 'FIND CLOTHES THAT MATCHES YOUR STYLE';
}

if (empty($hero_subheading)) {
    $hero_subheading = 'Browse through our diverse range of meticulously crafted garments, designed to bring out your individuality and cater to your sense of style.';
}

if (empty($hero_button_text)) {
    $hero_button_text = 'Shop Now';
}

if (empty($hero_button_link)) {
    $hero_button_link = function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : '#new-arrivals';
}

// Image URL processing
$image_url = '';
$image_alt = 'SHOP.CO Fashion Models';

if (!empty($hero_image)) {
    if (is_array($hero_image)) {
        $image_url = $hero_image['url'];
        $image_alt = !empty($hero_image['alt']) ? $hero_image['alt'] : $hero_heading;
    } elseif (is_numeric($hero_image)) {
        $image_url = wp_get_attachment_image_url($hero_image, 'full');
        $alt_meta  = get_post_meta($hero_image, '_wp_attachment_image_alt', true);
        if (!empty($alt_meta)) {
            $image_alt = $alt_meta;
        }
    } else {
        $image_url = $hero_image;
    }
}

if (empty($image_url)) {
    $image_url = get_template_directory_uri() . '/assets/images/hero-banner.png';
}
?>

<section class="hero-section">
    <div class="hero-content">
        <h1 class="hero-title"><?php echo esc_html($hero_heading); ?></h1>
        <p class="hero-subheading"><?php echo esc_html($hero_subheading); ?></p>
        
        <a href="<?php echo esc_url($hero_button_link); ?>" class="hero-cta-btn">
            <?php echo esc_html($hero_button_text); ?>
        </a>

        <!-- Mobile Hero Stats Counters -->
        <div class="hero-stats">
            <div class="hero-stat-item">
                <div class="hero-stat-number">200+</div>
                <div class="hero-stat-label">International Brands</div>
            </div>
            <div class="hero-stat-item">
                <div class="hero-stat-number">2,000+</div>
                <div class="hero-stat-label">High-Quality Products</div>
            </div>
            <div class="hero-stat-item">
                <div class="hero-stat-number">30,000+</div>
                <div class="hero-stat-label">Happy Customers</div>
            </div>
        </div>
    </div>

    <!-- Hero Image Banner with Vector Decorative Stars -->
    <div class="hero-image-wrapper">
        <!-- Top Right Star -->
        <svg class="star-decor star-decor--top-right" viewBox="0 0 56 56" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M28 0C28 15.464 15.464 28 0 28C15.464 28 28 40.536 28 56C28 40.536 40.536 28 56 28C40.536 28 28 15.464 28 0Z" fill="black"/>
        </svg>

        <!-- Middle Left Star -->
        <svg class="star-decor star-decor--middle-left" viewBox="0 0 44 44" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M22 0C22 12.1503 12.1503 22 0 22C12.1503 22 22 31.8497 22 44C22 31.8497 31.8497 22 44 22C31.8497 22 22 12.1503 22 0Z" fill="black"/>
        </svg>

        <img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($image_alt); ?>" class="hero-image" loading="eager">
    </div>
</section>
