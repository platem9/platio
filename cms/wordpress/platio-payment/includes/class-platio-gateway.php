<?php
/**
 * WooCommerce Payment Gateway для Platio.
 *
 * @package Platio_Payment
 */

defined('ABSPATH') || exit;

/**
 * Класс платёжного шлюза Platio.
 */
class WC_Gateway_Platio extends WC_Payment_Gateway
{
    /**
     * API токен.
     */
    private string $api_token;

    /**
     * ID магазина в Platio.
     */
    private string $shop_id;

    /**
     * URL API.
     */
    private string $api_url;

    /**
     * Язык формы оплаты.
     */
    private string $language;

    /**
     * Режим отладки.
     */
    private string $debug;

    /**
     * Логгер.
     */
    private ?WC_Logger $logger = null;

    /**
     * Конструктор.
     */
    public function __construct()
    {
        $this->id                 = 'platio';
        $this->icon               = PLATIO_PAYMENT_PLUGIN_URL . 'assets/platio-logo.png';
        $this->has_fields         = false;
        $this->method_title       = 'Platio';
        $this->method_description = 'Приём платежей через Platio';
        $this->supports           = ['products'];

        // Загрузка настроек.
        $this->init_form_fields();
        $this->init_settings();

        // Получение значений настроек.
        $this->title     = $this->get_option('title');
        $this->description = $this->get_option('description');
        $this->api_token = $this->get_option('api_token');
        $this->shop_id   = $this->get_option('shop_id');
        $this->api_url   = rtrim($this->get_option('api_url', 'https://platio.by/api/v3'), '/');
        $this->language  = $this->get_option('language', 'ru');
        $this->debug     = $this->get_option('debug', 'no');
        $this->enabled   = $this->get_option('enabled');

        // Сохранение настроек в админке.
        add_action('woocommerce_update_options_payment_gateways_' . $this->id, [$this, 'process_admin_options']);

        // Регистрация обработчика webhook.
        add_action('woocommerce_api_platio_payment', [$this, 'webhook_handler']);
    }

    /**
     * Определение полей настроек шлюза.
     */
    public function init_form_fields(): void
    {
        $this->form_fields = [
            'enabled' => [
                'title'   => __('Включить/Выключить', 'platio-payment'),
                'type'    => 'checkbox',
                'label'   => __('Включить Platio Payment Gateway', 'platio-payment'),
                'default' => 'no',
            ],
            'title' => [
                'title'       => __('Название', 'platio-payment'),
                'type'        => 'text',
                'description' => __('Название метода оплаты, которое видит покупатель при оформлении заказа.', 'platio-payment'),
                'default'     => 'Platio',
                'desc_tip'    => true,
            ],
            'description' => [
                'title'       => __('Описание', 'platio-payment'),
                'type'        => 'textarea',
                'description' => __('Описание метода оплаты для покупателя.', 'platio-payment'),
                'default'     => __('Оплата банковской картой через Platio', 'platio-payment'),
                'desc_tip'    => true,
            ],
            'api_token' => [
                'title'       => __('API Токен', 'platio-payment'),
                'type'        => 'text',
                'description' => __('Bearer-токен для авторизации API. Получите его в личном кабинете Platio.', 'platio-payment'),
                'default'     => '',
                'desc_tip'    => true,
            ],
            'shop_id' => [
                'title'       => __('ID магазина', 'platio-payment'),
                'type'        => 'text',
                'description' => __('Идентификатор магазина в системе Platio.', 'platio-payment'),
                'default'     => '',
                'desc_tip'    => true,
            ],
            'api_url' => [
                'title'       => __('URL API', 'platio-payment'),
                'type'        => 'text',
                'description' => __('Базовый URL API Platio.', 'platio-payment'),
                'default'     => 'https://platio.by/api/v3',
                'desc_tip'    => true,
            ],
            'language' => [
                'title'       => __('Язык', 'platio-payment'),
                'type'        => 'select',
                'description' => __('Язык платёжной формы.', 'platio-payment'),
                'default'     => 'ru',
                'options'     => [
                    'ru' => __('Русский', 'platio-payment'),
                    'en' => __('English', 'platio-payment'),
                ],
                'desc_tip'    => true,
            ],
            'debug' => [
                'title'       => __('Режим отладки', 'platio-payment'),
                'type'        => 'checkbox',
                'label'       => __('Включить логирование', 'platio-payment'),
                'description' => __('Логи сохраняются в WooCommerce → Статус → Журналы.', 'platio-payment'),
                'default'     => 'no',
                'desc_tip'    => true,
            ],
        ];
    }

    /**
     * Обработка платежа.
     *
     * @param int $order_id ID заказа.
     * @return array Результат обработки.
     */
    public function process_payment($order_id): array
    {
        $order = wc_get_order($order_id);

        if (!$order) {
            wc_add_notice(__('Заказ не найден.', 'platio-payment'), 'error');
            return ['result' => 'failure'];
        }

        $body = [
            'shop_id'             => (int) $this->shop_id,
            'amount'              => (float) $order->get_total(),
            'currency'            => strtolower($order->get_currency()),
            'description'         => sprintf('Оплата заказа №%s', $order->get_order_number()),
            'external_id'         => (string) $order->get_id(),
            'client'              => $order->get_billing_email(),
            'language'            => $this->language,
            'representation_type' => 1,
        ];

        $this->log('Создание платежа для заказа #' . $order_id . ': ' . wp_json_encode($body));

        $response = wp_remote_post($this->api_url . '/payments', [
            'timeout' => 30,
            'headers' => [
                'Authorization' => 'Bearer ' . $this->api_token,
                'Content-Type'  => 'application/json',
                'Accept'        => 'application/json',
            ],
            'body' => wp_json_encode($body),
        ]);

        if (is_wp_error($response)) {
            $error_message = $response->get_error_message();
            $this->log('Ошибка HTTP-запроса: ' . $error_message, 'error');
            wc_add_notice(
                __('Ошибка соединения с платёжной системой. Попробуйте позже.', 'platio-payment'),
                'error'
            );
            return ['result' => 'failure'];
        }

        $http_code     = wp_remote_retrieve_response_code($response);
        $response_body = wp_remote_retrieve_body($response);
        $data          = json_decode($response_body, true);

        $this->log('Ответ API (HTTP ' . $http_code . '): ' . $response_body);

        if ($http_code !== 200 || empty($data['success'])) {
            $error_message = $data['message'] ?? __('Неизвестная ошибка API.', 'platio-payment');
            $this->log('Ошибка создания платежа: ' . $error_message, 'error');
            wc_add_notice(
                sprintf(__('Ошибка создания платежа: %s', 'platio-payment'), esc_html($error_message)),
                'error'
            );
            return ['result' => 'failure'];
        }

        if (empty($data['data']['payment_url']) || empty($data['data']['id'])) {
            $this->log('Некорректный ответ API: отсутствует payment_url или id.', 'error');
            wc_add_notice(
                __('Некорректный ответ платёжной системы.', 'platio-payment'),
                'error'
            );
            return ['result' => 'failure'];
        }

        $payment_id  = $data['data']['id'];
        $payment_url = $data['data']['payment_url'];

        // Сохранение ID платежа в мета-данных заказа.
        $order->update_meta_data('_platio_payment_id', $payment_id);
        $order->update_status('pending', __('Ожидание оплаты через Platio.', 'platio-payment'));
        $order->save();

        $this->log('Платёж создан: ID=' . $payment_id . ', URL=' . $payment_url);

        return [
            'result'   => 'success',
            'redirect' => $payment_url,
        ];
    }

    /**
     * Обработчик webhook от Platio.
     */
    public function webhook_handler(): void
    {
        $webhook = new Platio_Webhook($this);
        $webhook->handle();
    }

    /**
     * Записать сообщение в лог.
     *
     * @param string $message Сообщение.
     * @param string $level   Уровень (info, error, debug).
     */
    public function log(string $message, string $level = 'info'): void
    {
        if ($this->debug !== 'yes') {
            return;
        }

        if ($this->logger === null) {
            $this->logger = wc_get_logger();
        }

        $this->logger->log($level, $message, ['source' => 'platio-payment']);
    }
}
