# Seller Ledger API for PHP

This is the official PHP client for the Seller Ledger API. The API documentation can be found [here](https://developers.sellerledger.com/#seller-ledger-api).

## Requirements

* PHP 8.0+
* [Guzzle](https://github.com/guzzle/guzzle) (installed via Composer)

## Installation

Use Composer to add `seller_ledger-php` as a dependency.

```
composer require sellerledger/seller_ledger-php
```

```json
{
  "require": {
    "sellerledger/seller_ledger-php": "^1.3"
  }
}
```

## Getting Started

```php
require __DIR__ . '/vendor/autoload.php';

$client = SellerLedger\Client::withApiKey("your-api-key-here");
```

All calls throw a `SellerLedger\Exception` (with the HTTP status as the exception code)
when the API responds with an error, so wrap calls in a `try/catch`.

## Connections

```php
$connection = $client->createConnection([
    "name"                       => "My Store",
    "balance_sheet_account_type" => "asset",
    "kind"                       => "sales_channel", // or payment_processor, financial_institution
    "platform"                   => "woocommerce",   // optional
    "external_id"                => "shop.example",  // optional: the same id returns the same connection
]);

$connectionId = $connection->id;
```

`kind` is required. A `sales_channel` books its orders the way Seller Ledger books Shopify's: an
order can say how it was paid, and payments through an outside processor post to a clearing
account for that processor until the processor's own data clears it.

To stop using a key (for example when the store disconnects), revoke it:

```php
$client->revokeApiKey();
```

## Orders & refunds

```php
$client->createOrder($connectionId, [
    "transaction_id"       => "1001",
    "transaction_date"     => "2026-01-15",
    "currency_code"        => "USD",
    "total_amount"         => 110.00,
    "items_subtotal"       => 100.00,
    "shipping_amount"      => 10.00,
    "ship_to_country_code" => "US",
    "ship_to_state"        => "TX",
    "ship_to_zip"          => "78701",
    "items"                => [
        [
            "product_name" => "Widget",
            "quantity"     => 1,
            "total_amount" => 100.00,
            "item_amount"  => 100.00,
        ],
    ],
]);

$client->createRefund($connectionId, [
    "transaction_id"           => "1001-refund",
    "transaction_reference_id" => "1001",
    "transaction_date"         => "2026-01-20",
    "currency_code"            => "USD",
    "total_amount"             => 20.00,
    "items_subtotal"           => 20.00,
]);
```

Add `payments` to say how an order was paid, or how a refund was returned:

```php
"payments" => [[
    "transaction_id"       => "1001-stripe",      // your id, unique within the connection
    "processor"            => "stripe",           // stripe, paypal, woopayments, square, cash, check, ...
    "amount"               => 110.00,
    "paid_at"              => "2026-01-15T10:00:00Z",
    "processor_charge_id"  => "ch_3Q...",         // the processor's own ids link it to the processor's data
    "processor_payment_id" => "pi_3Q...",
]],
```

## Payments, refunds and payouts (sales channel and payment processor connections)

A connection whose kind is `sales_channel` or `payment_processor` can send the money it
paid out. Send each payment with its fee, each refund under the payment it refunds, and the
payout; anything else the payout took (monthly fees, adjustments) is a transaction on the
same connection with the payout's id.

```php
$client->createPayment($processorConnectionId, [
    "transaction_id"      => "ch_3Q...",          // optional; your id, unique within the connection
    "amount"              => 110.00,              // what the buyer paid
    "fee_amount"          => 3.49,                // the processor's fee on it
    "currency_code"       => "USD",
    "paid_at"             => "2026-01-15T10:00:00Z",
    "processor_charge_id" => "ch_3Q...",          // links it to the store's order payment
    "payout_id"           => "po_123",
]);

$client->createPaymentRefund($processorConnectionId, "ch_3Q...", [
    "transaction_id" => "re_3Q...",               // optional
    "amount"         => 20.00,                    // never negative; refunds of a payment cannot exceed it
    "fee_amount"     => 0.00,                     // the fee the processor gave back, if any
    "currency_code"  => "USD",
    "paid_at"        => "2026-01-18T10:00:00Z",
    "payout_id"      => "po_123",
]);

$client->createTransaction([
    "connection_id"    => $processorConnectionId,
    "transaction_id"   => "fee_jan",
    "transaction_date" => "2026-01-19T00:00:00Z",
    "transacted_with"  => "WooPayments",
    "description"      => "Monthly fee",
    "amount"           => -5.00,
    "currency_code"    => "USD",
    "category_id"      => $expenseCategoryId,
    "payout_id"        => "po_123",
]);

$client->createPayout($processorConnectionId, [
    "payout_id"     => "po_123",
    "amount"        => 81.51,                     // what reached the bank
    "currency_code" => "USD",
    "payout_date"   => "2026-01-20T00:00:00Z",
    "status"        => "paid",                    // paid, in_transit, pending, failed, canceled
]);
```

Each has `get`, `update` and `delete` methods too (`getPayments`, `updatePayment`,
`deletePaymentRefund`, `getPayouts`, ...). A payout is reconciled against everything sent with
its `payout_id`, whichever arrives first. An order or refund sent without `payments` can carry
a `payout_id` itself; one sent with `payments` is settled by those payments.

## Sales tax calculation

Calculate the sales tax owed on an order. The request shape mirrors an order;
the response is the decoded `tax` object.

```php
$tax = $client->calculateSalesTax([
    "ship_to_country_code" => "US",
    "ship_to_state"        => "TX",
    "ship_to_zip"          => "78701",
    "items_subtotal"       => 100.00,
    "shipping_amount"      => 10.00,
    "items"                => [
        [
            "product_name" => "Widget",
            "quantity"     => 1,
            "total_amount" => 100.00,
            "item_amount"  => 100.00,
        ],
    ],
]);

if ($tax->has_nexus) {
    $rate   = $tax->rate;              // combined rate as a fraction, e.g. 0.0825
    $amount = $tax->amount_to_collect; // total tax to collect
}
```

A short timeout (or any other Guzzle request option) can be passed as the second
argument so a slow response never blocks a checkout:

```php
$tax = $client->calculateSalesTax($params, ["timeout" => 5, "connect_timeout" => 3]);
```

## Development

```
composer install
composer run tests
```
