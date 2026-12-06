<?php
define('ABSPATH', __DIR__);
class WooCommerce {}
$actions = [];
function add_action($hook, $callback) { $GLOBALS['actions'][$hook] = $callback; }
function add_submenu_page($parent, $title, $label, $capability, $slug, $callback) {
    if ($parent !== 'woocommerce' || $capability !== 'manage_woocommerce' || $slug !== 'haydato-woocommerce-ruc') {
        throw new RuntimeException('El menú no está protegido como se esperaba.');
    }
    $callback();
}
function haydato_ruc_render_page($capability) {
    if ($capability !== 'manage_woocommerce') throw new RuntimeException('Permiso incorrecto.');
}
function current_user_can($capability) { return $capability === 'manage_woocommerce' && $GLOBALS['allowed']; }
function add_query_arg($key, $value, $url) { return $url . '?' . $key . '=' . $value; }
function admin_url($path) { return 'https://shop.example.invalid/wp-admin/' . $path; }
function esc_url($url) { return htmlspecialchars($url, ENT_QUOTES); }

require __DIR__ . '/../haydato-woocommerce-ruc/haydato-woocommerce-ruc.php';
$actions['admin_menu']();
foreach ([false, true] as $allowed) {
    ob_start();
    $actions['woocommerce_admin_order_data_after_billing_address']();
    $link = ob_get_clean();
    if ($allowed !== (strpos($link, 'admin.php?page=haydato-woocommerce-ruc') !== false)) {
        throw new RuntimeException('Enlace de pedido inesperado.');
    }
}
echo "WooCommerce: menú y visibilidad del enlace verificados.\n";
