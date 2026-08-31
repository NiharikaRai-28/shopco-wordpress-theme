<?php
/**
 * Header template for SHOP.CO Mobile Theme
 *
 * @package SHOP.CO Mobile Theme
 */

$site_logo = function_exists('get_field') ? get_field('site_logo') : null;
$logo_url  = '';

if (!empty($site_logo)) {
    if (is_array($site_logo)) {
        $logo_url = $site_logo['url'];
    } elseif (is_numeric($site_logo)) {
        $logo_url = wp_get_attachment_image_url($site_logo, 'full');
    } else {
        $logo_url = $site_logo;
    }
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title><?php wp_title('|', true, 'right'); ?><?php bloginfo('name'); ?></title>
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div class="site-wrapper">

    <!-- 1. Top Announcement Bar -->
    <?php get_template_part('template-parts/announcement-bar'); ?>

    <!-- 2. Mobile Site Header -->
    <header class="site-header">
        <div class="site-header__container">
            <div class="site-header__left">
                <!-- Hamburger Menu Icon -->
                <button id="mobile-menu-toggle-btn" class="mobile-menu-toggle" aria-label="Open Navigation Menu">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M3 12H21M3 6H21M3 18H21" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>

                <!-- Brand Logo -->
                <a href="<?php echo esc_url(home_url('/')); ?>" class="site-logo">
                    <?php if (!empty($logo_url)) : ?>
                        <img src="<?php echo esc_url($logo_url); ?>" alt="<?php bloginfo('name'); ?>" class="site-logo__img">
                    <?php else : ?>
                        <span class="site-logo__text">SHOP.CO</span>
                    <?php endif; ?>
                </a>
            </div>

            <!-- Action Icons (Search, Cart, Account) -->
            <div class="site-header__actions">
                <a href="#" class="header-icon-btn" aria-label="Search">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M21 21L15 15M17 10C17 13.866 13.866 17 10 17C6.13401 17 3 13.866 3 10C3 6.13401 6.13401 3 10 3C13.866 3 17 6.13401 17 10Z" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </a>

                <a href="<?php echo function_exists('wc_get_cart_url') ? esc_url(wc_get_cart_url()) : '#'; ?>" class="header-icon-btn" aria-label="Cart">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M1 1H5L7.68 14.39C7.77144 14.8504 8.02191 15.264 8.38755 15.5583C8.75318 15.8526 9.2107 16.009 9.68 16H19.4C19.8693 16.009 20.3268 15.8526 20.6925 15.5583C21.0581 15.264 21.3086 14.8504 21.4 14.39L23 6H6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <circle cx="9" cy="21" r="1" fill="currentColor"/>
                        <circle cx="20" cy="21" r="1" fill="currentColor"/>
                    </svg>
                    <?php if (function_exists('WC') && WC()->cart && WC()->cart->get_cart_contents_count() > 0) : ?>
                        <span class="header-icon-btn__badge"><?php echo esc_html(WC()->cart->get_cart_contents_count()); ?></span>
                    <?php endif; ?>
                </a>

                <a href="<?php echo function_exists('wc_get_account_endpoint_url') ? esc_url(wc_get_account_endpoint_url('dashboard')) : '#'; ?>" class="header-icon-btn" aria-label="User Account">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M20 21V19C20 17.9391 19.5786 16.9217 18.8284 16.1716C18.0783 15.4214 17.0609 15 16 15H8C6.93913 15 5.92172 15.4214 5.17157 16.1716C4.42143 16.9217 4 17.9391 4 19V21" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <circle cx="12" cy="7" r="4" stroke="currentColor" stroke-width="2"/>
                    </svg>
                </a>
            </div>
        </div>
    </header>

    <!-- Mobile Navigation Drawer -->
    <div id="mobile-nav-modal" class="mobile-nav-modal">
        <div class="mobile-nav-content">
            <div class="mobile-nav-header">
                <span class="site-logo__text">SHOP.CO</span>
                <button id="mobile-menu-close-btn" class="header-icon-btn" aria-label="Close Menu">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M18 6L6 18M6 6L18 18" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
            </div>
            <ul class="mobile-nav-list">
                <li><a href="#new-arrivals">Shop</a></li>
                <li><a href="#new-arrivals">On Sale</a></li>
                <li><a href="#new-arrivals">New Arrivals</a></li>
                <li><a href="#brands">Brands</a></li>
            </ul>
        </div>
    </div>
