<?php
/**
 * SHOP.CO Mobile Theme functions and definitions
 *
 * @package SHOP.CO Mobile Theme
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

/**
 * 1. Setup Theme Support & Enqueues
 */
function shopco_theme_setup() {
    // Add default posts and comments RSS feed links to head.
    add_theme_support('automatic-feed-links');

    // Let WordPress manage the document title.
    add_theme_support('title-tag');

    // Enable support for Post Thumbnails on posts and pages.
    add_theme_support('post-thumbnails');

    // Add support for Custom Logo.
    add_theme_support('custom-logo', array(
        'height'      => 40,
        'width'       => 160,
        'flex-height' => true,
        'flex-width'  => true,
    ));

    // HTML5 markup support
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'script',
        'style',
    ));

    // WooCommerce Support
    add_theme_support('woocommerce');
    add_theme_support('wc-product-gallery-zoom');
    add_theme_support('wc-product-gallery-lightbox');
    add_theme_support('wc-product-gallery-slider');
}
add_action('after_setup_theme', 'shopco_theme_setup');

/**
 * 2. Enqueue Scripts and Styles
 */
function shopco_theme_scripts() {
    // Theme base stylesheet
    wp_enqueue_style('shopco-style', get_stylesheet_uri(), array(), '1.0.0');

    // Main custom mobile stylesheet
    wp_enqueue_style('shopco-main-css', get_template_directory_uri() . '/assets/css/main.css', array(), '1.0.0');

    // Main custom JavaScript
    wp_enqueue_script('shopco-main-js', get_template_directory_uri() . '/assets/js/main.js', array(), '1.0.0', true);
}
add_action('wp_enqueue_scripts', 'shopco_theme_scripts');

/**
 * 3. Register ACF Local Field Group Programmatically
 * Automatically registers Homepage Content Fields in WP Admin when ACF is active
 */
function shopco_register_acf_field_group() {
    if (function_exists('acf_add_local_field_group')) {

        // Get WooCommerce Categories for field choices if WC active
        $wc_cat_choices = array('' => '-- Default / All Products --');
        if (taxonomy_exists('product_cat')) {
            $terms = get_terms(array(
                'taxonomy'   => 'product_cat',
                'hide_empty' => false,
            ));
            if (!is_wp_error($terms) && !empty($terms)) {
                foreach ($terms as $term) {
                    $wc_cat_choices[$term->slug] = $term->name . ' (' . $term->slug . ')';
                }
            }
        }

        acf_add_local_field_group(array(
            'key' => 'group_shopco_homepage',
            'title' => 'HOMEPAGE CONTENT (SHOP.CO)',
            'fields' => array(
                // Tab 1: Announcement Bar
                array(
                    'key' => 'field_tab_announcement',
                    'label' => 'Announcement',
                    'name' => '',
                    'type' => 'tab',
                    'placement' => 'top',
                ),
                array(
                    'key' => 'field_announcement_text',
                    'label' => 'Announcement Text',
                    'name' => 'announcement_text',
                    'type' => 'textarea',
                    'instructions' => 'Enter text or HTML link to display in the top black announcement bar.',
                    'default_value' => 'Sign up and get 20% off to your first order. <a href="#" class="announcement-bar__link">Sign Up Now</a>',
                    'rows' => 2,
                ),

                // Tab 2: Hero Section
                array(
                    'key' => 'field_tab_hero',
                    'label' => 'Hero Banner',
                    'name' => '',
                    'type' => 'tab',
                    'placement' => 'top',
                ),
                array(
                    'key' => 'field_hero_heading',
                    'label' => 'Hero Heading',
                    'name' => 'hero_heading',
                    'type' => 'text',
                    'instructions' => 'Main bold heading text for hero banner.',
                    'default_value' => 'FIND CLOTHES THAT MATCHES YOUR STYLE',
                ),
                array(
                    'key' => 'field_hero_subheading',
                    'label' => 'Hero Subheading',
                    'name' => 'hero_subheading',
                    'type' => 'textarea',
                    'instructions' => 'Subheading paragraph text.',
                    'default_value' => 'Browse through our diverse range of meticulously crafted garments, designed to bring out your individuality and cater to your sense of style.',
                    'rows' => 3,
                ),
                array(
                    'key' => 'field_hero_button_text',
                    'label' => 'Button Text',
                    'name' => 'hero_button_text',
                    'type' => 'text',
                    'default_value' => 'Shop Now',
                ),
                array(
                    'key' => 'field_hero_button_link',
                    'label' => 'Button Link URL',
                    'name' => 'hero_button_link',
                    'type' => 'text',
                    'default_value' => '#new-arrivals',
                ),
                array(
                    'key' => 'field_hero_image',
                    'label' => 'Hero Image',
                    'name' => 'hero_image',
                    'type' => 'image',
                    'instructions' => 'Upload high quality fashion photo for the mobile hero banner.',
                    'return_format' => 'array',
                    'preview_size' => 'medium',
                ),

                // Tab 3: Brand Logos Repeater
                array(
                    'key' => 'field_tab_brands',
                    'label' => 'Brand Logos',
                    'name' => '',
                    'type' => 'tab',
                    'placement' => 'top',
                ),
                array(
                    'key' => 'field_brand_logos',
                    'label' => 'Brand List',
                    'name' => 'brand_logos',
                    'type' => 'repeater',
                    'instructions' => 'Add, remove, or reorder brands displayed in the black brand section.',
                    'layout' => 'table',
                    'button_label' => 'Add Brand',
                    'sub_fields' => array(
                        array(
                            'key' => 'field_brand_name',
                            'label' => 'Brand Name',
                            'name' => 'brand_name',
                            'type' => 'text',
                        ),
                        array(
                            'key' => 'field_brand_icon',
                            'label' => 'Brand Logo / Icon',
                            'name' => 'brand_icon',
                            'type' => 'image',
                            'return_format' => 'url',
                            'preview_size' => 'thumbnail',
                        ),
                        array(
                            'key' => 'field_brand_link',
                            'label' => 'Brand Link (Optional)',
                            'name' => 'brand_link',
                            'type' => 'text',
                        ),
                    ),
                ),

                // Tab 4: New Arrivals Section
                array(
                    'key' => 'field_tab_new_arrivals',
                    'label' => 'New Arrivals',
                    'name' => '',
                    'type' => 'tab',
                    'placement' => 'top',
                ),
                array(
                    'key' => 'field_new_arrivals_collection',
                    'label' => 'Connected Collection / Category',
                    'name' => 'new_arrivals_collection',
                    'type' => 'select',
                    'instructions' => 'Select the WooCommerce category/collection to display products from under New Arrivals.',
                    'choices' => $wc_cat_choices,
                    'allow_null' => 1,
                    'multiple' => 0,
                ),
            ),
            'location' => array(
                array(
                    array(
                        'param' => 'page_type',
                        'operator' => '==',
                        'value' => 'front_page',
                    ),
                ),
                array(
                    array(
                        'param' => 'page_template',
                        'operator' => '==',
                        'value' => 'front-page.php',
                    ),
                ),
            ),
            'menu_order' => 0,
            'position' => 'normal',
            'style' => 'default',
            'label_placement' => 'top',
            'instruction_placement' => 'label',
        ));
    }
}
add_action('acf/init', 'shopco_register_acf_field_group');

/**
 * 4. Custom Meta Box Fallback (Ensures CMS editing works even if ACF plugin is not installed)
 */
function shopco_add_fallback_meta_boxes() {
    if (!function_exists('get_field')) {
        add_meta_box(
            'shopco_homepage_fallback_meta',
            'HOMEPAGE CONTENT SETTINGS (Fallback Meta Box)',
            'shopco_render_fallback_meta_box',
            'page',
            'normal',
            'high'
        );
    }
}
add_action('add_meta_boxes', 'shopco_add_fallback_meta_boxes');

function shopco_render_fallback_meta_box($post) {
    wp_nonce_field('shopco_save_meta_box', 'shopco_meta_nonce');

    $announcement_text = get_post_meta($post->ID, 'announcement_text', true);
    $hero_heading      = get_post_meta($post->ID, 'hero_heading', true);
    $hero_subheading   = get_post_meta($post->ID, 'hero_subheading', true);
    $hero_button_text  = get_post_meta($post->ID, 'hero_button_text', true);
    $hero_button_link  = get_post_meta($post->ID, 'hero_button_link', true);
    $new_arrivals_cat  = get_post_meta($post->ID, 'new_arrivals_collection', true);
    ?>
    <div style="padding: 10px 0;">
        <p><strong>Announcement Bar Text:</strong></p>
        <textarea name="announcement_text" rows="2" style="width:100%;"><?php echo esc_textarea($announcement_text); ?></textarea>
        
        <p><strong>Hero Heading:</strong></p>
        <input type="text" name="hero_heading" value="<?php echo esc_attr($hero_heading); ?>" style="width:100%;">

        <p><strong>Hero Subheading:</strong></p>
        <textarea name="hero_subheading" rows="3" style="width:100%;"><?php echo esc_textarea($hero_subheading); ?></textarea>

        <p><strong>Hero Button Text:</strong></p>
        <input type="text" name="hero_button_text" value="<?php echo esc_attr($hero_button_text); ?>" style="width:100%;">

        <p><strong>Hero Button Link:</strong></p>
        <input type="text" name="hero_button_link" value="<?php echo esc_attr($hero_button_link); ?>" style="width:100%;">

        <p><strong>New Arrivals Category Slug:</strong></p>
        <input type="text" name="new_arrivals_collection" value="<?php echo esc_attr($new_arrivals_cat); ?>" style="width:100%;" placeholder="e.g. t-shirts, jeans, clothing">
    </div>
    <?php
}

function shopco_save_fallback_meta_box($post_id) {
    if (!isset($_POST['shopco_meta_nonce']) || !wp_verify_nonce($_POST['shopco_meta_nonce'], 'shopco_save_meta_box')) {
        return;
    }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    if (!current_user_can('edit_page', $post_id)) {
        return;
    }

    $fields = array('announcement_text', 'hero_heading', 'hero_subheading', 'hero_button_text', 'hero_button_link', 'new_arrivals_collection');
    foreach ($fields as $field) {
        if (isset($_POST[$field])) {
            update_post_meta($post_id, $field, sanitize_text_field($_POST[$field]));
        }
    }
}
add_action('save_post', 'shopco_save_fallback_meta_box');
