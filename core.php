<?php
/*
Plugin Name: WooCommerce Discount Countdown Plugin
Plugin URI: https://wordpress.org/plugins/wc-countdown-offer
Description: WooCommerce Discount Countdown Plugin
Author: Mohsen Hooshangi
Version: 1.0.0
Licence: GPLv2 or Later
Author URI: http://mh-develop.local
*/
defined('ABSPATH') || exit;
if(in_array('woocommerce/woocommerce.php',apply_filters('active_plugin',get_option('active_plugins'))));

define('WC_CDT_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('WC_CDT_PLUGIN_URL', plugin_dir_URL(__FILE__));

    function wc_wct_register_assets()
    {
        //CSS
        wp_register_style('wc-cdt-style', WC_CDT_PLUGIN_URL . 'assets/css/style.css', '', '1.0.0');
        wp_enqueue_style('wc-cdt-style');
        //JS
        wp_register_script('wc-cdt-main-js', WC_CDT_PLUGIN_URL . 'assets/js/main.js', ['jquery'], '1.0.0', '');
        wp_enqueue_script('wc-cdt-main-js');
    }
    add_action('wp_enqueue_scripts', 'wc_wct_register_assets');
    
    include WC_CDT_PLUGIN_DIR.'_inc/add-custom-fields-coupon.php';
    include WC_CDT_PLUGIN_DIR.'view/countdown.php';