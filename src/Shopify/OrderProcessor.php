<?php
declare(strict_types=1);

namespace App\Shopify;

use App\Logger;
use App\Integrations\CrmClient;

final class OrderProcessor
{
    public function __construct(
        private Logger $logger,
        private ?CrmClient $crm = null
    ) {}

    /**
     * @param array<string,mixed> $order
     */
    public function handleOrderCreated(array $order): void
    {
        $orderId = $order['id'] ?? null;

        // Example: log + optional CRM sync
        $this->logger->info('Shopify order received', [
            'order_id' => $orderId,
            'email' => $order['email'] ?? null,
            'total_price' => $order['total_price'] ?? null,
            'currency' => $order['currency'] ?? null,
        ]);

        if ($this->crm) {
            $result = $this->crm->syncOrder($order);

            if ($result['ok']) {
                $this->logger->info('CRM sync success', ['order_id' => $orderId, 'status' => $result['status']]);
            } else {
                $this->logger->error('CRM sync failed', [
                    'order_id' => $orderId,
                    'status' => $result['status'],
                    'error' => $result['error'],
                ]);
            }
        }
    }
}