<?php
declare(strict_types=1);

namespace App\Integrations;

final class CrmClient
{
    public function __construct(
        private string $baseUrl,
        private string $apiKey
    ) {}

    /**
     * @param array<string,mixed> $order
     */
    public function syncOrder(array $order): array
    {
        $url = rtrim($this->baseUrl, '/') . '/api/orders';

        $payload = [
            'external_id' => $order['id'] ?? null,
            'email' => $order['email'] ?? null,
            'total_price' => $order['total_price'] ?? null,
            'currency' => $order['currency'] ?? null,
            'created_at' => $order['created_at'] ?? null,
        ];

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'Authorization: Bearer ' . $this->apiKey,
            ],
            CURLOPT_POSTFIELDS => json_encode($payload, JSON_UNESCAPED_SLASHES),
            CURLOPT_TIMEOUT => 20,
        ]);

        $resp = curl_exec($ch);
        $status = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $err = $resp === false ? curl_error($ch) : null;
        curl_close($ch);

        return [
            'ok' => $status >= 200 && $status < 300,
            'status' => $status,
            'error' => $err,
            'response' => $resp,
        ];
    }
}