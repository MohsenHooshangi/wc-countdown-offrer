<?php

function wc_cdt_count_down_layout()
{
    $args = [
        'post_type' => 'shop_coupon',
        'posts_per_page' => 1,
        'orderby' => 'post_modified',
        'order' => 'desc',
        'post_status' => 'publish',
        'meta_key' => '_wc_cdt_active',
        'meta_value' => 'yes',
        'meta_compare' => '='
    
    ];
    $query = new WP_Query($args);
   /* print_r($query->get_posts());*/
    foreach ($query->get_posts() as $result) {
        $coupon_id = $result->ID;
    }
    ?>
    <div class="cdt-wrapper" style="<?php echo get_post_meta($coupon_id, '_wc_cdt_camp_banner_url',true) !='' ? 'background-image:url('. get_post_meta($coupon_id, '_wc_cdt_camp_banner_url',true) .');background-repeat:no-repeat;background-size:cover;height:168px' :'' ?>">
        <div class="wct-right-side">
            <?php if (get_post_meta($coupon_id, '_wc_cdt_camp_banner_url',true) == ''): ?>
                <p class="camp-title"><?php echo get_post_meta($coupon_id,'_wc_cdt_camp_title',true) ?></p>
                <div class="coupon-title">کد تخفیف : <span><?php echo get_post_meta($coupon_id,'_wc_cdt_coupon_title',true) ?></span></div>
            <?php endif ?>
        </div>
        <div id="cdt-countdown">
            <?php $date_expires = get_post_meta($coupon_id,'date_expires',true);
            $date_expires = date('m/d/Y H:i:s',$date_expires);
            ?>
            <script>countDown(<?php echo json_encode($date_expires) ?>)</script>
        </div>
    </div>
    
    <?php
}

add_shortcode('wc_cdt_count_down', 'wc_cdt_count_down_layout');