<?php
/**
 * Template part for displaying the Brand Logos Section
 * Dynamic ACF Repeater system for adding/removing brand logos
 *
 * @package SHOP.CO Mobile Theme
 */

$brand_logos = function_exists('get_field') ? get_field('brand_logos') : array();

// Default fallback brands if ACF repeater is empty
if (empty($brand_logos) || !is_array($brand_logos)) {
    $theme_uri = get_template_directory_uri();
    $brand_logos = array(
        array(
            'brand_name' => 'VERSACE',
            'brand_icon' => $theme_uri . '/assets/images/brands/versace.svg',
            'brand_link' => '#'
        ),
        array(
            'brand_name' => 'ZARA',
            'brand_icon' => $theme_uri . '/assets/images/brands/zara.svg',
            'brand_link' => '#'
        ),
        array(
            'brand_name' => 'GUCCI',
            'brand_icon' => $theme_uri . '/assets/images/brands/gucci.svg',
            'brand_link' => '#'
        ),
        array(
            'brand_name' => 'PRADA',
            'brand_icon' => $theme_uri . '/assets/images/brands/prada.svg',
            'brand_link' => '#'
        ),
        array(
            'brand_name' => 'Calvin Klein',
            'brand_icon' => $theme_uri . '/assets/images/brands/calvin-klein.svg',
            'brand_link' => '#'
        ),
    );
}
?>

<section class="brands-section">
    <div class="brands-container">
        <?php foreach ($brand_logos as $brand) : 
            $name = !empty($brand['brand_name']) ? $brand['brand_name'] : 'Brand';
            $link = !empty($brand['brand_link']) ? $brand['brand_link'] : '';
            $icon = !empty($brand['brand_icon']) ? $brand['brand_icon'] : '';

            // Handle image field types (array, ID, string URL)
            $icon_url = '';
            if (is_array($icon)) {
                $icon_url = isset($icon['url']) ? $icon['url'] : '';
            } elseif (is_numeric($icon)) {
                $icon_url = wp_get_attachment_image_url($icon, 'full');
            } else {
                $icon_url = $icon;
            }
        ?>
            <div class="brand-item">
                <?php if (!empty($link)) : ?>
                    <a href="<?php echo esc_url($link); ?>" title="<?php echo esc_attr($name); ?>" target="_blank" rel="noopener">
                <?php endif; ?>

                <?php if (!empty($icon_url)) : ?>
                    <img src="<?php echo esc_url($icon_url); ?>" alt="<?php echo esc_attr($name); ?>" class="brand-item__logo" loading="lazy">
                <?php else : ?>
                    <span class="brand-item__text"><?php echo esc_html($name); ?></span>
                <?php endif; ?>

                <?php if (!empty($link)) : ?>
                    </a>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>
</section>
