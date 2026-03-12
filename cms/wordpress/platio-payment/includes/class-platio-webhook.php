<?php
/**
 * Обработчик webhook-уведомлений от Platio.
 *
 * @package Platio_Payment
 */

defined('ABSPATH') || exit;

/**
 * Класс для обработки входящих webhook от Platio.
 */
class Platio_Webhook
{
    /**
     * Обязательные поля в payload.
     */
    private const REQUIRED_FIELDS = ['id', 'amount', 'currency', 'uuid', 'payment_status'];

    /**
     * Допустимые статусы платежа.
     */
    private const VALID_STATUSES = ['success', 'cancel'];

    /**
     * Экземпляр шлюза.
     */
    private WC_Gateway_Platio $gateway;

    /**
     * Конструктор.
     *
     * @param WC_Gateway_Platio $gateway Экземпляр шлюза.
     */
    public function __construct(WC_Gateway_Platio $gateway)
    {
        $this->gateway = $gateway;
    }

    /**
     * Обработка входящего webhook.
     */
    public function handle(): void
    {
        $raw_body = file_get_contents('php://input');

        $this->gateway->log('Webhook получен: ' . $raw_body);

        // Декодирование JSON.
        $payload = json_decode($raw_body, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            $this->gateway->log('Ошибка декодирования JSON: ' . json_last_error_msg(), 'error');
            $this->send_response(false, 'Invalid JSON payload.', 400);
            return;
        }

        // Валидация обязательных полей.
        foreach (self::REQUIRED_FIELDS as $field) {
            if (!isset($payload[$field])) {
                $this->gateway->log("Отсутствует обязательное поле: {$field}", 'error');
                $this->send_response(false, "Missing required field: {$field}.", 400);
                return;
            }
        }

        // Валидация статуса.
        $payment_status = $payload['payment_status'];
        if (!in_array($payment_status, self::VALID_STATUSES, true)) {
            $this->gateway->log("Неизвестный статус платежа: {$payment_status}", 'error');
            $this->send_response(false, "Invalid payment_status: {$payment_status}.", 400);
            return;
        }

        // Поиск заказа по uuid (external_id = order_id).
        $order_id = $payload['uuid'];
        $order    = wc_get_order($order_id);

        if (!$order) {
            $this->gateway->log("Заказ не найден: {$order_id}", 'error');
            $this->send_response(false, "Order not found: {$order_id}.", 400);
            return;
        }

        // Проверка, что заказ ещё не оплачен.
        if ($order->is_paid()) {
            $this->gateway->log("Заказ #{$order_id} уже оплачен, пропускаем.", 'info');
            $this->send_response(true, 'Order already paid.');
            return;
        }

        $platio_payment_id = $payload['id'];

        if ($payment_status === 'success') {
            $order->payment_complete((string) $platio_payment_id);
            $order->add_order_note(
                sprintf('Платёж Platio #%s успешно обработан.', $platio_payment_id)
            );
            $this->gateway->log("Заказ #{$order_id}: платёж #{$platio_payment_id} успешно обработан.");
        } elseif ($payment_status === 'cancel') {
            $order->update_status('failed', 'Платёж Platio отменён.');
            $this->gateway->log("Заказ #{$order_id}: платёж #{$platio_payment_id} отменён.");
        }

        $this->send_response(true, 'Webhook processed.');
    }

    /**
     * Отправить JSON-ответ и завершить выполнение.
     *
     * @param bool   $success Успешность обработки.
     * @param string $message Сообщение.
     * @param int    $code    HTTP-код ответа.
     */
    private function send_response(bool $success, string $message = '', int $code = 200): void
    {
        status_header($code);
        header('Content-Type: application/json; charset=utf-8');

        $response = ['success' => $success];
        if ($message !== '') {
            $response['message'] = $message;
        }

        echo wp_json_encode($response);
        exit;
    }
}
