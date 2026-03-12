<?php

namespace Platio\Payment\PaySystem;

use Bitrix\Main\Request;
use Bitrix\Sale\Payment;
use Bitrix\Sale\PaySystem\ServiceHandler;
use Bitrix\Sale\PaySystem\ServiceResult;
use Platio\Payment\Api\PlatioApi;

class PlatioHandler extends ServiceHandler
{
    /**
     * Инициализация оплаты — создаёт платёж в Platio и перенаправляет на страницу оплаты.
     */
    public function initiatePay(Payment $payment, Request $request = null): ServiceResult
    {
        $result = new ServiceResult();

        $params = $this->getParamsBusValue($payment);

        $apiToken = $params['PLATIO_API_TOKEN'] ?? '';
        $shopId = $params['PLATIO_SHOP_ID'] ?? '';
        $apiUrl = $params['PLATIO_API_URL'] ?? 'https://platio.by/api/v3';
        $language = $params['PLATIO_LANGUAGE'] ?? 'ru';

        if (empty($apiToken) || empty($shopId)) {
            $result->addError(
                new \Bitrix\Main\Error('Не заданы настройки подключения Platio (API токен или ID магазина)')
            );
            return $result;
        }

        /** @var \Bitrix\Sale\Order $order */
        $order = $payment->getOrder();

        $requestData = [
            'shop_id' => (int) $shopId,
            'amount' => (float) $payment->getSum(),
            'currency' => strtolower($payment->getField('CURRENCY')),
            'description' => 'Оплата заказа №' . $order->getField('ACCOUNT_NUMBER'),
            'external_id' => (string) $payment->getId(),
            'language' => $language,
            'representation_type' => 1,
        ];

        // Добавить email клиента, если доступен
        $propertyCollection = $order->getPropertyCollection();
        $emailProperty = $propertyCollection->getUserEmail();
        if ($emailProperty !== null) {
            $email = $emailProperty->getValue();
            if (!empty($email)) {
                $requestData['client'] = $email;
            }
        }

        try {
            $apiResponse = PlatioApi::request(
                'POST',
                rtrim($apiUrl, '/') . '/payments',
                $apiToken,
                $requestData
            );

            if (!empty($apiResponse['success']) && !empty($apiResponse['data']['payment_url'])) {
                $paymentUrl = $apiResponse['data']['payment_url'];
                $platioPaymentId = $apiResponse['data']['id'] ?? '';

                $result->setPaymentUrl($paymentUrl);

                $result->setPsData([
                    'PS_STATUS_DESCRIPTION' => 'Platio payment ID: ' . $platioPaymentId,
                ]);
            } else {
                $errorMessage = $apiResponse['message'] ?? 'Неизвестная ошибка при создании платежа';
                $result->addError(new \Bitrix\Main\Error($errorMessage));
            }
        } catch (\RuntimeException $e) {
            $result->addError(new \Bitrix\Main\Error($e->getMessage()));
        }

        return $result;
    }

    /**
     * Получить ID оплаты Битрикс из данных webhook.
     */
    public function getPaymentIdFromRequest(Request $request): int
    {
        $inputRaw = file_get_contents('php://input');
        $payload = json_decode($inputRaw, true);

        if (is_array($payload) && isset($payload['uuid'])) {
            return (int) $payload['uuid'];
        }

        return 0;
    }

    /**
     * Обработка callback от Platio.
     */
    public function processRequest(Payment $payment, Request $request): ServiceResult
    {
        $result = new ServiceResult();

        $inputRaw = file_get_contents('php://input');
        $payload = json_decode($inputRaw, true);

        if (!is_array($payload) || empty($payload['payment_status']) || !isset($payload['uuid'])) {
            $result->addError(new \Bitrix\Main\Error('Некорректный payload от Platio'));
            return $result;
        }

        $paymentStatus = $payload['payment_status'];
        $amount = $payload['amount'] ?? null;

        $psFields = [
            'PS_STATUS_CODE' => $paymentStatus,
            'PS_RESPONSE_DATE' => new \Bitrix\Main\Type\DateTime(),
        ];

        if ($paymentStatus === 'success') {
            $psFields['PS_STATUS'] = 'Y';
            $psFields['PS_SUM'] = (float) $amount;

            $result->setOperationType(ServiceResult::MONEY_COMING);
        } elseif ($paymentStatus === 'cancel') {
            $psFields['PS_STATUS'] = 'N';
        } else {
            $result->addError(
                new \Bitrix\Main\Error('Неизвестный статус платежа: ' . $paymentStatus)
            );
            return $result;
        }

        $result->setPsData($psFields);

        return $result;
    }

    /**
     * Список поддерживаемых валют.
     *
     * @return string[]
     */
    public function getCurrencyList(): array
    {
        return ['RUB'];
    }

    /**
     * Тестовый режим не поддерживается.
     */
    public static function isTestMode(Payment $payment = null): bool
    {
        return false;
    }
}
