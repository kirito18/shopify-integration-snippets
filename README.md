# Shopify Integration Snippets (PHP)

Production-style Shopify webhook integration examples built in pure PHP.

Demonstrates:

-   Secure HMAC validation (Shopify standard)
-   Webhook receiver for `orders/create`
-   CRM synchronization pattern
-   Structured logging
-   Clean separation of concerns
-   Security best practices

> Designed to showcase real-world ecommerce backend integration skills.

------------------------------------------------------------------------

## 🧭 Webhook Architecture

~~~mermaid
flowchart LR
  A["Shopify"] -->|orders/create webhook| B["Webhook Endpoint"]
  B --> C["HMAC Validation"]
  C --> D["Order Processor"]
  D --> E["CRM Integration"]
  D --> F["Structured Logging"]
~~~

------------------------------------------------------------------------

## 🚀 Quick Start

### 1) Requirements

-   PHP 8.0+

------------------------------------------------------------------------

### 2) Configure environment

~~~bash
cp .env.example .env
~~~

Set:

-   `SHOPIFY_WEBHOOK_SECRET`
-   `CRM_BASE_URL`
-   `CRM_API_KEY`

------------------------------------------------------------------------

### 3) Run local server

~~~bash
php -S 127.0.0.1:8000 -t public
~~~

Webhook endpoint:

    POST http://127.0.0.1:8000/webhook.php

------------------------------------------------------------------------

## 🔐 HMAC Validation

Shopify sends the HMAC signature in:

    X-Shopify-Hmac-Sha256

Validation logic:

~~~php
$calculated = base64_encode(
    hash_hmac('sha256', $rawBody, $secret, true)
);

hash_equals($calculated, $hmacHeader);
~~~

If invalid:

-   HTTP 401 returned
-   Error logged
-   Request rejected

------------------------------------------------------------------------

## 📦 Example Webhook Payload

See:

`examples/sample-shopify-order.json`

Represents a realistic Shopify order structure including:

-   line_items
-   customer data
-   total_price
-   financial_status

------------------------------------------------------------------------

## 🔄 Use Cases

-   Sync Shopify orders to external CRM
-   Push order data into fulfillment systems
-   Trigger automation workflows
-   Store order data in internal database
-   Integrate with marketing systems

------------------------------------------------------------------------

## ⚠️ Common Integration Pitfalls

### 1️⃣ HMAC Validation Failure

Incorrect base64 handling or missing raw body usage.

### 2️⃣ Double Processing

Webhook retries without idempotency protection.

### 3️⃣ Timeout Failures

CRM API slow response causing Shopify retries.

### 4️⃣ Missing Logging

No audit trail for webhook failures.

------------------------------------------------------------------------

## 🏗 Recommended Production Enhancements

-   Add idempotency key handling
-   Add retry queue (RabbitMQ / SQS)
-   Add correlation ID tracing
-   Store webhook events before processing
-   Add webhook replay protection

------------------------------------------------------------------------

## 📁 Project Structure

    shopify-integration-snippets/
    ├─ public/
    │  └─ webhook.php
    ├─ src/
    │  ├─ Logger.php
    │  ├─ Shopify/
    │  │   ├─ HmacValidator.php
    │  │   └─ OrderProcessor.php
    │  └─ Integrations/
    │      └─ CrmClient.php
    ├─ storage/
    │  └─ logs/
    ├─ examples/
    │  └─ sample-shopify-order.json
    ├─ .env.example
    └─ README.md

------------------------------------------------------------------------

## 🪵 Logging Example

Logs are written in JSON format:

~~~json
{
  "ts": "2026-02-15T00:00:00Z",
  "level": "INFO",
  "message": "Shopify order received",
  "context": {
    "order_id": 1234567890,
    "email": "customer@example.com"
  }
}
~~~

------------------------------------------------------------------------

## 🎯 What This Demonstrates

-   Backend API integration expertise
-   Webhook security handling
-   Ecommerce automation experience
-   Clean architecture separation
-   Production-oriented thinking

------------------------------------------------------------------------

## 📬 Author

**Rober Lopez**\
Backend & API Integration Specialist · Ecommerce Automation ·
UX/UI-minded Engineer

-   🌐 Website: https://roberlopez.com
-   💻 GitHub: https://github.com/kirito18
-   🔗 LinkedIn: https://www.linkedin.com/in/web-rober-lopez/
