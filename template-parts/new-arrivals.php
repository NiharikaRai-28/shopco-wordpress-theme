<?php
/**
 * Template part for displaying New Arrivals section
 * Dynamic 2-product grid driven by WooCommerce category selection
 *
 * @package SHOP.CO Mobile Theme
 */

$selected_category = function_exists('get_field') ? get_field('new_arrivals_collection') : '';
$products_to_show  = 2; // Exactly 2 product cards as per assignment requirement

$products = array();

// Query WooCommerce Products if WooCommerce is active
if (class_exists('WooCommerce')) {
    $args = array(
        'post_type'      => 'product',
        'posts_per_page' => $products_to_show,
        'post_status'    => 'publish',
        'orderby'        => 'date',
        'order'          => 'DESC',
    );

    // Filter by selected taxonomy term if specified
    if (!empty($selected_category)) {
        $field_type = is_numeric($selected_category) ? 'term_id' : 'slug';
        if (is_object($selected_category) && isset($selected_category->slug)) {
            $selected_category = $selected_category->slug;
            $field_type = 'slug';
        }

        $args['tax_query'] = array(
            array(
                'taxonomy' => 'product_cat',
                'field'    => $field_type,
                'terms'    => $selected_category,
            ),
        );
    }

    $wc_query = new WP_Query($args);

    if ($wc_query->have_posts()) {
        while ($wc_query->have_posts()) {
            $wc_query->the_post();
            global $product;
            if (!$product || !is_a($product, 'WC_Product')) {
                $product = wc_get_product(get_the_ID());
            }

            if ($product) {
                $regular_price = $product->get_regular_price();
                $sale_price    = $product->get_sale_price();
                $current_price = $product->get_price();
                
                $discount_pct = 0;
                if (!empty($regular_price) && !empty($sale_price) && $regular_price > $sale_price) {
                    $discount_pct = round((($regular_price - $sale_price) / $regular_price) * 100);
                }

                $products[] = array(
                    'title'         => get_the_title(),
                    'link'          => get_permalink(),
                    'image'         => get_the_post_thumbnail_url(get_the_ID(), 'medium') ? get_the_post_thumbnail_url(get_the_ID(), 'medium') : wc_placeholder_img_src(),
                    'price'         => wc_price($current_price),
                    'raw_price'     => '$' . $current_price,
                    'regular_price' => !empty($regular_price) && $regular_price > $current_price ? '$' . $regular_price : '',
                    'discount_pct'  => $discount_pct > 0 ? '-' . $discount_pct . '%' : '',
                    'rating'        => $product->get_average_rating() ? $product->get_average_rating() : 4.5,
                );
            }
        }
        wp_reset_postdata();
    }
}

// Fallback Default Products matching Figma Design if WooCommerce has no items
if (empty($products)) {
    $theme_uri = get_template_directory_uri();
    $products = array(
        array(
            'title'         => 'T-SHIRT WITH TAPE DETAILS',
            'link'          => '#',
            'image'         => $theme_uri . '/assets/images/product-tshirt.png',
            'price'         => '$120',
            'regular_price' => '',
            'discount_pct'  => '',
            'rating'        => 4.5,
        ),
        array(
            'title'         => 'SKINNY FIT JEANS',
            'link'          => '#',
            'image'         => $theme_uri . '/assets/images/product-jeans.png',
            'price'         => '$240',
            'regular_price' => '$260',
            'discount_pct'  => '-20%',
            'rating'        => 3.5,
        ),
    );
}

// Category View All link URL
$view_all_url = '#';
if (class_exists('WooCommerce')) {
    if (!empty($selected_category)) {
        $term = is_numeric($selected_category) ? get_term($selected_category, 'product_cat') : get_term_by('slug', $selected_category, 'product_cat');
        if ($term && !is_wp_error($term)) {
            $view_all_url = get_term_link($term);
        }
    }
    if ($view_all_url === '#' || is_wp_error($view_all_url)) {
        $view_all_url = wc_get_page_permalink('shop');
    }
}
?>

<section id="new-arrivals" class="new-arrivals-section">
    <h2 class="section-title">NEW ARRIVALS</h2>

    <div class="products-grid">
        <?php foreach ($products as $item) : 
            $rating_val = floatval($item['rating']);
            $full_stars = floor($rating_val);
            $has_half   = ($rating_val - $full_stars) >= 0.3;
        ?>
            <article class="product-card">
                <a href="<?php echo esc_url($item['link']); ?>" class="product-card__image-holder">
                    <img src="<?php echo esc_url($item['image']); ?>" alt="<?php echo esc_attr($item['title']); ?>" class="product-card__image" loading="lazy">
                </a>

                <h3 class="product-card__title">
                    <a href="<?php echo esc_url($item['link']); ?>"><?php echo esc_html($item['title']); ?></a>
                </h3>

                <div class="product-card__rating">
                    <div class="stars-list" aria-label="Rating: <?php echo esc_attr($item['rating']); ?> out of 5">
                        <?php for ($i = 0; $i < 5; $i++) : ?>
                            <?php if ($i < $full_stars) : ?>
                                <!-- Full Star SVG -->
                                <svg class="star-icon" viewBox="0 0 18 17" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M9 0L11.7063 5.48312L17.7554 6.36149L13.3777 10.6279L14.4107 16.6385L9 13.794L3.58931 16.6385L4.6223 10.6279L0.244599 6.36149L6.29372 5.48312L9 0Z"/>
                                </svg>
                            <?php elseif ($i == $full_stars && $has_half) : ?>
                                <!-- Half Star SVG -->
                                <svg class="star-icon" viewBox="0 0 18 17" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M9 0L11.7063 5.48312L17.7554 6.36149L13.3777 10.6279L14.4107 16.6385L9 13.794V0Z"/>
                                </svg>
                            <?php else : ?>
                                <!-- Empty Star SVG -->
                                <svg class="star-icon" viewBox="0 0 18 17" fill="none" stroke="currentColor" stroke-width="1.5" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M9 0L11.7063 5.48312L17.7554 6.36149L13.3777 10.6279L14.4107 16.6385L9 13.794L3.58931 16.6385L4.6223 10.6279L0.244599 6.36149L6.29372 5.48312L9 0Z"/>
                                </svg>
                            <?php endif; ?>
                        <?php endfor; ?>
                    </div>
                    <span class="rating-score"><?php echo esc_html($item['rating']); ?>/5</span>
                </div>

                <div class="product-card__price-box">
                    <span class="price-current"><?php echo wp_kses_post($item['price']); ?></span>
                    
                    <?php if (!empty($item['regular_price'])) : ?>
                        <span class="price-old"><?php echo esc_html($item['regular_price']); ?></span>
                    <?php endif; ?>

                    <?php if (!empty($item['discount_pct'])) : ?>
                        <span class="discount-badge"><?php echo esc_html($item['discount_pct']); ?></span>
                    <?php endif; ?>
                </div>
            </article>
        <?php endforeach; ?>
    </div>

    <a href="<?php echo esc_url($view_all_url); ?>" class="view-all-btn">
        View All
    </a>
</section>
