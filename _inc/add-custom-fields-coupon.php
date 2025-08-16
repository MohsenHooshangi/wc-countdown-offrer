<?php

add_action('woocommerce_coupon_options','wc_cdt_add_custom_coupon_fields');

function wc_cdt_add_custom_coupon_fields($post_id){
    echo '<h5 style="margin: 20px 14px">تنظیمات contDown timer</h5>';
  woocommerce_wp_checkbox([
      'id'=>'wc_cdt_coupon_checkbox_id',
      'label'=>'فعال - غیر فعال',
      'description'=>'تیک این گزینه را  بزنید تا countDown timer فعال شود',
      'desc_tip'=>true,
      'value'=>get_post_meta($post_id,'_wc_cdt_active',true),
      /*'wrapper_class'=>'wc_test',
      'name'=>'my_field'*/

      
  ]);
    woocommerce_wp_text_input([
        'id'=>'wc_cdt_camp_title',
        'label'=>'عنوان کمپین',
        'description'=>'عنوان کمپین را وارد نمایید مثلا : کمپین نورزی',
        'placeholder'=>'عنوان کمپین را وارد نمایید ...',
        'desc_tip'=>true,
        'value'=>get_post_meta($post_id,'_wc_cdt_camp_title',true)
    
    ]);
    woocommerce_wp_text_input([
        'id'=>'wc_cdt_coupon_title',
        'label'=>'عنوان کوپن',
        'description'=>'عنوان کوپن را وارد نمایید مثلا : NOUROOZ',
        'placeholder'=>'عنوان کوپن را وارد نمایید ...',
        'desc_tip'=>true,
        'style'=>'direction:ltr',
        'value'=>get_post_meta($post_id,'_wc_cdt_coupon_title',true)
    
    ]);
    woocommerce_wp_text_input([
        'id'=>'wc_cdt_camp_banner_url',
        'label'=>'لینک بنر',
        'description'=>'url بنر را وارد نمایید',
        'placeholder'=>'URL...',
        'desc_tip'=>true,
        'style'=>'direction:ltr',
        'value'=>get_post_meta($post_id,'_wc_cdt_camp_banner_url',true)
    
    ]);
}

add_action('woocommerce_coupon_options_save','wc_cdt_save_custom_coupon_fields');
function wc_cdt_save_custom_coupon_fields($post_id){
        $checkbox = isset($_POST['wc_cdt_coupon_checkbox_id'])? 'yes' :'no';
        update_post_meta($post_id,'_wc_cdt_active',$checkbox);
        update_post_meta($post_id,'_wc_cdt_camp_title',$_POST['wc_cdt_camp_title']);
        update_post_meta($post_id,'_wc_cdt_coupon_title',$_POST['wc_cdt_coupon_title']);
    update_post_meta($post_id,'_wc_cdt_camp_banner_url',$_POST['wc_cdt_camp_banner_url']);
}