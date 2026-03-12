<?php

/**
 * Webhook endpoint для приёма callback-уведомлений от Platio.
 *
 * URL: https://yoursite.com/bitrix/tools/platio_callback.php
 */

use Bitrix\Main\Loader;
use Bitrix\Sale\PaySystem\Manager as PaySystemManager;

// Подключение ядра Битрикс
require_once $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php';

// Подключение модуля sale
if (!Loader::includeModule('sale')) {
    sendJsonResponse(['error' => 'Module sale is not installed'], 500);
}

// Подключение модуля platio.payment
if (!Loader::includeModule('platio.payment')) {
    sendJsonResponse(['error' => 'Module platio.payment is not installed'], 500);
}

// Чтение и декодирование входящих данных
$inputRaw = file_get_contents('php://input');
$payload = json_decode($inputRaw, true);

if (!is_array($payload) || empty($payload['uuid']) || empty($payload['payment_status'])) {
    sendJsonResponse(['error' => 'Invalid payload'], 400);
}

$paymentId = (int) $payload['uuid'];

if ($paymentId <= 0) {
    sendJsonResponse(['error' => 'Invalid payment ID'], 400);
}

// Поиск оплаты по ID
$paymentData = \Bitrix\Sale\Payment::getList([
    'filter' => ['ID' => $paymentId],
    'select' => ['ID', 'ORDER_ID', 'PAY_SYSTEM_ID'],
    'limit' => 1,
])->fetch();

if (!$paymentData) {
    sendJsonResponse(['error' => 'Payment not found'], 404);
}

// Обработка запроса через менеджер платёжных систем
try {
    $result = PaySystemManager::processRequest(
        $paymentData['PAY_SYSTEM_ID'],
        $paymentId
    );

    if ($result->isSuccess()) {
        sendJsonResponse(['status' => 'ok']);
    } else {
        $errors = [];
        foreach ($result->getErrors() as $error) {
            $errors[] = $error->getMessage();
        }
        sendJsonResponse(['error' => implode('; ', $errors)], 500);
    }
} catch (\Exception $e) {
    sendJsonResponse(['error' => $e->getMessage()], 500);
}

/**
 * Отправить JSON-ответ и завершить выполнение.
 *
 * @param array $data   Данные ответа
 * @param int   $status HTTP-код ответа
 */
function sendJsonResponse(array $data, int $status = 200): never
{
    http_response_code($status);
    header('Content-Type: application/json');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    die();
}
