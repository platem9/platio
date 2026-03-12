<?php

/**
 * @package     Platio Payment Plugin
 * @subpackage  System.platio
 * @author      Platio
 * @copyright   (C) Platio. All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

defined('_JEXEC') or die;

use Joomla\CMS\Plugin\PluginHelper;
use Joomla\Registry\Registry;

require_once __DIR__ . '/PlatioApi.php';

/**
 * Helper class for creating payments through the Platio API.
 *
 * Can be used from any Joomla component or module:
 *
 * ```php
 * require_once JPATH_PLUGINS . '/system/plg_system_platio/helpers/PlatioPayment.php';
 * $url = PlatioPayment::createPaymentUrl(1500.00, 'rub', 'Оплата заказа', 'order-123', 'client@email.com');
 * ```
 */
class PlatioPayment
{
    /**
     * Creates a payment and returns the payment URL.
     *
     * @param   float        $amount       Payment amount.
     * @param   string       $currency     Currency code (e.g. 'rub', 'byn').
     * @param   string       $description  Payment description.
     * @param   string       $externalId   External order ID for identification.
     * @param   string|null  $client       Client email (optional).
     *
     * @return  string  Payment URL for redirecting the user.
     *
     * @throws  \RuntimeException  If plugin is not configured or API request fails.
     */
    public static function createPaymentUrl(
        float $amount,
        string $currency,
        string $description,
        string $externalId,
        ?string $client = null
    ): string {
        $plugin = PluginHelper::getPlugin('system', 'plg_system_platio');

        if (!$plugin) {
            throw new \RuntimeException('Platio plugin is not installed or not enabled');
        }

        $params = new Registry($plugin->params);

        $apiToken = $params->get('api_token', '');
        $shopId   = (int) $params->get('shop_id', 0);
        $apiUrl   = $params->get('api_url', 'https://platio.by/api/v3');
        $language = $params->get('language', 'ru');
        $debug    = (bool) $params->get('debug', 0);

        if (empty($apiToken) || $shopId <= 0) {
            throw new \RuntimeException('Platio plugin is not configured: missing api_token or shop_id');
        }

        $api = new PlatioApi($apiUrl, $apiToken, $debug);

        $paymentData = [
            'shop_id'             => $shopId,
            'amount'              => $amount,
            'currency'            => $currency,
            'description'         => $description,
            'external_id'         => $externalId,
            'language'            => $language,
            'representation_type' => 1,
        ];

        if ($client !== null && $client !== '') {
            $paymentData['client'] = $client;
        }

        $result = $api->createPayment($paymentData);

        if (empty($result['success']) || empty($result['data']['payment_url'])) {
            $errorMsg = $result['message'] ?? 'Unknown error from Platio API';
            throw new \RuntimeException('Failed to create payment: ' . $errorMsg);
        }

        return $result['data']['payment_url'];
    }
}
