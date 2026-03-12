<?php

/**
 * @package     Platio Payment Plugin
 * @subpackage  System.platio
 * @author      Platio
 * @copyright   (C) Platio. All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

namespace Platio\Plugin\System\Platio\Extension;

defined('_JEXEC') or die;

use Joomla\CMS\Application\CMSApplication;
use Joomla\CMS\Log\Log;
use Joomla\CMS\Plugin\CMSPlugin;
use Joomla\Event\DispatcherInterface;
use Joomla\Event\Event;
use Joomla\Event\SubscriberInterface;

/**
 * Platio Payment system plugin.
 *
 * Handles payment creation via Platio API and webhook callbacks.
 */
class Platio extends CMSPlugin implements SubscriberInterface
{
    /**
     * Application object.
     *
     * @var CMSApplication
     */
    protected $app;

    /**
     * Autoload language files.
     *
     * @var bool
     */
    protected $autoloadLanguage = true;

    /**
     * Log category.
     *
     * @var string
     */
    private const LOG_CATEGORY = 'plg_system_platio';

    /**
     * Constructor.
     *
     * @param   DispatcherInterface  $dispatcher  The event dispatcher.
     * @param   array                $config      Plugin configuration.
     */
    public function __construct(DispatcherInterface $dispatcher, array $config)
    {
        parent::__construct($dispatcher, $config);

        Log::addLogger(
            ['text_file' => 'plg_system_platio.log.php'],
            Log::ALL,
            [self::LOG_CATEGORY]
        );
    }

    /**
     * Returns an array of events this subscriber will listen to.
     *
     * @return  array<string, string>
     */
    public static function getSubscribedEvents(): array
    {
        return [
            'onAfterRoute' => 'onAfterRoute',
        ];
    }

    /**
     * Handles onAfterRoute event.
     *
     * Intercepts requests to com_platio for webhook callbacks and payment creation.
     *
     * @param   Event  $event  The event object.
     *
     * @return  void
     */
    public function onAfterRoute(Event $event): void
    {
        $input = $this->app->getInput();

        if ($input->getCmd('option') !== 'com_platio') {
            return;
        }

        $task = $input->getCmd('task', '');

        match ($task) {
            'callback' => $this->handleCallback(),
            'pay'      => $this->handlePay(),
            default    => null,
        };
    }

    /**
     * Handles webhook callback from Platio.
     *
     * Reads POST JSON payload, validates required fields,
     * triggers onPlatioPaymentCallback event, and returns JSON response.
     *
     * @return  void
     */
    private function handleCallback(): void
    {
        $this->log('Webhook callback received', Log::INFO);

        try {
            $rawBody = file_get_contents('php://input');

            if (empty($rawBody)) {
                $this->sendJsonResponse(['success' => false, 'error' => 'Empty request body'], 400);
                return;
            }

            $payload = json_decode($rawBody, true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                $this->log('Invalid JSON in webhook: ' . json_last_error_msg(), Log::ERROR);
                $this->sendJsonResponse(['success' => false, 'error' => 'Invalid JSON'], 400);
                return;
            }

            // Validate required fields
            $requiredFields = ['id', 'amount', 'currency', 'uuid', 'payment_status'];
            $missingFields  = [];

            foreach ($requiredFields as $field) {
                if (!isset($payload[$field])) {
                    $missingFields[] = $field;
                }
            }

            if (!empty($missingFields)) {
                $this->log('Missing webhook fields: ' . implode(', ', $missingFields), Log::ERROR);
                $this->sendJsonResponse([
                    'success' => false,
                    'error'   => 'Missing required fields: ' . implode(', ', $missingFields),
                ], 400);
                return;
            }

            // Validate payment_status value
            if (!in_array($payload['payment_status'], ['success', 'cancel'], true)) {
                $this->log('Invalid payment_status: ' . $payload['payment_status'], Log::ERROR);
                $this->sendJsonResponse([
                    'success' => false,
                    'error'   => 'Invalid payment_status value',
                ], 400);
                return;
            }

            // Optional: verify callback secret
            $secret = $this->params->get('callback_secret', '');

            if (!empty($secret)) {
                $headerSecret = $this->app->getInput()->server->getString('HTTP_X_PLATIO_SECRET', '');

                if ($headerSecret !== $secret) {
                    $this->log('Callback secret mismatch', Log::WARNING);
                    $this->sendJsonResponse(['success' => false, 'error' => 'Unauthorized'], 403);
                    return;
                }
            }

            $this->log(sprintf(
                'Webhook payload: id=%d, uuid=%s, status=%s, amount=%s %s',
                $payload['id'],
                $payload['uuid'],
                $payload['payment_status'],
                $payload['amount'],
                $payload['currency']
            ), Log::INFO);

            // Trigger Joomla event for other extensions to handle the payment callback
            $this->app->triggerEvent('onPlatioPaymentCallback', [$payload]);

            $this->sendJsonResponse(['success' => true]);
        } catch (\Throwable $e) {
            $this->log('Webhook processing error: ' . $e->getMessage(), Log::ERROR);
            $this->sendJsonResponse(['success' => false, 'error' => 'Internal server error'], 500);
        }
    }

    /**
     * Handles payment creation request.
     *
     * Reads payment parameters from GET/POST, creates a payment via API,
     * and redirects the user to the payment URL.
     *
     * @return  void
     */
    private function handlePay(): void
    {
        $this->log('Payment creation requested', Log::INFO);

        try {
            $input = $this->app->getInput();

            $amount      = (float) $input->getString('amount', '0');
            $currency    = $input->getString('currency', 'rub');
            $description = $input->getString('description', '');
            $externalId  = $input->getString('external_id', '');
            $client      = $input->getString('client', '');

            // Validate required parameters
            if ($amount <= 0) {
                $this->sendJsonResponse(['success' => false, 'error' => 'Invalid amount'], 400);
                return;
            }

            if (empty($externalId)) {
                $this->sendJsonResponse(['success' => false, 'error' => 'external_id is required'], 400);
                return;
            }

            $apiToken = $this->params->get('api_token', '');
            $shopId   = (int) $this->params->get('shop_id', 0);
            $apiUrl   = $this->params->get('api_url', 'https://platio.by/api/v3');
            $language = $this->params->get('language', 'ru');
            $debug    = (bool) $this->params->get('debug', 0);

            if (empty($apiToken) || $shopId <= 0) {
                $this->log('Plugin not configured: missing api_token or shop_id', Log::ERROR);
                $this->sendJsonResponse(['success' => false, 'error' => 'Plugin not configured'], 500);
                return;
            }

            require_once __DIR__ . '/../../helpers/PlatioApi.php';

            $api = new \PlatioApi($apiUrl, $apiToken, $debug);

            $paymentData = [
                'shop_id'             => $shopId,
                'amount'              => $amount,
                'currency'            => $currency,
                'description'         => $description,
                'external_id'         => $externalId,
                'language'            => $language,
                'representation_type' => 1,
            ];

            if (!empty($client)) {
                $paymentData['client'] = $client;
            }

            $result = $api->createPayment($paymentData);

            if (!empty($result['success']) && !empty($result['data']['payment_url'])) {
                $this->log('Payment created, redirecting to: ' . $result['data']['payment_url'], Log::INFO);
                $this->app->redirect($result['data']['payment_url']);
            } else {
                $errorMsg = $result['message'] ?? 'Unknown API error';
                $this->log('Payment creation failed: ' . $errorMsg, Log::ERROR);
                $this->sendJsonResponse(['success' => false, 'error' => $errorMsg], 500);
            }
        } catch (\Throwable $e) {
            $this->log('Payment creation error: ' . $e->getMessage(), Log::ERROR);
            $this->sendJsonResponse(['success' => false, 'error' => 'Internal server error'], 500);
        }
    }

    /**
     * Sends a JSON response and terminates the application.
     *
     * @param   array  $data        Response data.
     * @param   int    $statusCode  HTTP status code.
     *
     * @return  void
     */
    private function sendJsonResponse(array $data, int $statusCode = 200): void
    {
        $this->app->setHeader('Content-Type', 'application/json; charset=utf-8');
        $this->app->setHeader('HTTP/1.1', (string) $statusCode);

        http_response_code($statusCode);

        echo json_encode($data, JSON_UNESCAPED_UNICODE);

        $this->app->close();
    }

    /**
     * Logs a message if debug mode is enabled or the level is WARNING or higher.
     *
     * @param   string  $message  The log message.
     * @param   int     $level    The log level.
     *
     * @return  void
     */
    private function log(string $message, int $level = Log::DEBUG): void
    {
        $debug = (bool) $this->params->get('debug', 0);

        // Always log warnings and errors; debug messages only when debug is enabled
        if ($debug || $level <= Log::WARNING) {
            Log::add($message, $level, self::LOG_CATEGORY);
        }
    }
}
