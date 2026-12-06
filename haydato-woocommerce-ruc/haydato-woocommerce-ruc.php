<?php
/**
 * Plugin Name: Haydato RUC para WooCommerce
 * Description: Enlaza la consulta fiscal de Haydato desde los pedidos de WooCommerce.
 * Version: 0.1.0
 * Requires at least: 6.5
 * Requires PHP: 7.4
 * Requires Plugins: woocommerce, haydato-ruc
 * License: MIT
 */

if (!defined('ABSPATH')) {
    exit;
}

add_action('before_woocommerce_init', function () {
    if (class_exists(\Automattic\WooCommerce\Utilities\FeaturesUtil::class)) {
        \Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility('custom_order_tables', __FILE__, true);
    }
});

add_action('admin_menu', function () {
    if (!class_exists('WooCommerce') || !function_exists('haydato_ruc_render_page')) {
        return;
    }
    add_submenu_page('woocommerce', 'Consulta RUC', 'Consulta RUC', 'manage_woocommerce', 'haydato-woocommerce-ruc', function () {
        haydato_ruc_render_page('manage_woocommerce');
    });
});

add_action('woocommerce_admin_order_data_after_billing_address', function () {
    if (!function_exists('haydato_ruc_render_page') || !current_user_can('manage_woocommerce')) {
        return;
    }
    $url = add_query_arg('page', 'haydato-woocommerce-ruc', admin_url('admin.php'));
    echo '<p><a target="_blank" rel="noopener" href="' . esc_url($url) . '">Consultar RUC con Haydato</a></p>';
});
