<?php
/**
 * Plugin Name: Platio Payment Gateway
 * Plugin URI: https://platio.by
 * Description: Приём платежей через Platio для WooCommerce
 * Version: 1.0.0
 * Author: Platio
 * Author URI: https://platio.by
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: platio-payment
 * Domain Path: /languages
 * Requires PHP: 8.1
 * Requires at least: 6.0
 * WC requires at least: 7.0
 * WC tested up to: 9.0
 */

defined('ABSPATH') || exit;

define('PLATIO_PAYMENT_VERSION', '1.0.0');
define('PLATIO_PAYMENT_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('PLATIO_PAYMENT_PLUGIN_URL', plugin_dir_url(__FILE__));
define('PLATIO_PAYMENT_PLUGIN_BASENAME', plugin_basename(__FILE__));

/**
 * Проверка наличия WooCommerce при активации плагина.
 */
function platio_payment_activation_check(): void
{
    if (!class_exists('WooCommerce')) {
        deactivate_plugins(PLATIO_PAYMENT_PLUGIN_BASENAME);
        wp_die(
            esc_html__(
                'Плагин Platio Payment Gateway требует установленный и активированный WooCommerce.',
                'platio-payment'
            ),
            'Plugin Activation Error',
            ['back_link' => true]
        );
    }
}
register_activation_hook(__FILE__, 'platio_payment_activation_check');

/**
 * Инициализация плагина после загрузки всех плагинов.
 */
function platio_payment_init(): void
{
    if (!class_exists('WooCommerce')) {
        return;
    }

    require_once PLATIO_PAYMENT_PLUGIN_DIR . 'includes/class-platio-webhook.php';
    require_once PLATIO_PAYMENT_PLUGIN_DIR . 'includes/class-platio-gateway.php';
}
add_action('plugins_loaded', 'platio_payment_init');

/**
 * Регистрация платёжного шлюза в WooCommerce.
 *
 * @param array $gateways Список шлюзов.
 * @return array
 */
function platio_payment_add_gateway(array $gateways): array
{
    $gateways[] = 'WC_Gateway_Platio';
    return $gateways;
}
add_filter('woocommerce_payment_gateways', 'platio_payment_add_gateway');

/**
 * Добавление ссылки на настройки в список плагинов.
 *
 * @param array $links Ссылки плагина.
 * @return array
 */
function platio_payment_plugin_links(array $links): array
{
    $settings_link = sprintf(
        '<a href="%s">%s</a>',
        admin_url('admin.php?page=wc-settings&tab=checkout&section=platio'),
        __('Настройки', 'platio-payment')
    );
    array_unshift($links, $settings_link);
    return $links;
}
add_filter('plugin_action_links_' . PLATIO_PAYMENT_PLUGIN_BASENAME, 'platio_payment_plugin_links');
