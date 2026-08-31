<?php
/**
 * Template part for displaying the top Announcement Bar
 *
 * @package SHOP.CO Mobile Theme
 */

// Retrieve ACF Field value or default fallback
$announcement_text = function_exists('get_field') ? get_field('announcement_text') : '';

// Fallback text if field is empty or ACF is not yet configured
if (empty($announcement_text)) {
    $announcement_text = 'Sign up and get 20% off to your first order. <a href="#" class="announcement-bar__link">Sign Up Now</a>';
}
?>

<div id="announcement-bar" class="announcement-bar">
    <div class="announcement-bar__content">
        <div class="announcement-bar__text">
            <?php echo wp_kses_post($announcement_text); ?>
        </div>
        <button id="announcement-close-btn" class="announcement-bar__close" aria-label="Close Announcement">
            <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M13 1L1 13M1 1L13 13" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </button>
    </div>
</div>
