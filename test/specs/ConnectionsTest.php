<?php
namespace SellerLedger\Tests\specs;

use GuzzleHttp\Psr7\Response;
use SellerLedger\Tests\SellerLedgerTestBase;

class ConnectionsTest extends SellerLedgerTestBase
{
    public function testCreateConnectionSendsKindAndExternalId()
    {
      $this->http->append(new Response(201, [], json_encode([
        "connection" => ["id" => "conn-1", "name" => "WooCommerce (shop.example)", "kind" => "sales_channel", "platform" => "woocommerce"]
      ])));

      $response = $this->client->createConnection([
        "name" => "WooCommerce (shop.example)",
        "balance_sheet_account_type" => "asset",
        "kind" => "sales_channel",
        "platform" => "woocommerce",
        "external_id" => "shop.example",
      ]);

      $request = reset($this->history)['request'];
      $this->assertSame('POST', $request->getMethod());
      $this->assertSame('/connections', $request->getUri()->getPath());
      $this->assertSame('sales_channel', json_decode((string) $request->getBody())->kind);
      $this->assertSame('conn-1', $response->id);
      $this->assertSame('sales_channel', $response->kind);
    }

    public function testCreatePayout()
    {
      $this->http->append(new Response(201, [], json_encode([
        "payout" => ["payout_id" => "po_1", "amount" => "52.13", "currency_code" => "USD", "status" => "paid"]
      ])));

      $response = $this->client->createPayout("conn-2", [
        "payout_id" => "po_1",
        "amount" => "52.13",
        "currency_code" => "USD",
        "payout_date" => "2026-11-14T00:00:00Z",
      ]);

      $request = reset($this->history)['request'];
      $this->assertSame('POST', $request->getMethod());
      $this->assertSame('/connections/conn-2/payouts', $request->getUri()->getPath());
      $this->assertSame('2026-11-14T00:00:00Z', json_decode((string) $request->getBody())->payout_date);
      $this->assertSame('po_1', $response->payout_id);
    }

    public function testUpdateAndDeletePayout()
    {
      $this->http->append(new Response(200, [], json_encode(["payout" => ["payout_id" => "po_1", "status" => "failed"]])));
      $this->http->append(new Response(200, [], json_encode(["payout" => ["payout_id" => "po_1"]])));

      $updated = $this->client->updatePayout("conn-2", "po_1", ["status" => "failed"]);
      $this->client->deletePayout("conn-2", "po_1");

      $this->assertSame('PUT', $this->history[0]['request']->getMethod());
      $this->assertSame('/connections/conn-2/payouts/po_1', $this->history[0]['request']->getUri()->getPath());
      $this->assertSame('DELETE', $this->history[1]['request']->getMethod());
      $this->assertSame('failed', $updated->status);
    }

    public function testCreatePaymentWithItsFeeAndPayout()
    {
      $this->http->append(new Response(201, [], json_encode([
        "payment" => ["transaction_id" => "pay_1", "amount" => "54.0", "fee_amount" => "1.87", "net_amount" => "52.13",
                      "payout_id" => "po_1"]
      ])));

      $response = $this->client->createPayment("conn-2", [
        "transaction_id" => "pay_1",
        "amount" => "54.00",
        "fee_amount" => "1.87",
        "currency_code" => "USD",
        "paid_at" => "2026-11-10T12:00:00Z",
        "processor_charge_id" => "ch_1",
        "payout_id" => "po_1",
      ]);

      $request = reset($this->history)['request'];
      $this->assertSame('POST', $request->getMethod());
      $this->assertSame('/connections/conn-2/payments', $request->getUri()->getPath());
      $this->assertSame('ch_1', json_decode((string) $request->getBody())->processor_charge_id);
      $this->assertSame('52.13', $response->net_amount);
    }

    public function testPaymentRefundsLiveUnderTheirPayment()
    {
      $this->http->append(new Response(201, [], json_encode([
        "refund" => ["transaction_id" => "re_1", "transaction_reference_id" => "pay_1", "amount" => "20.0"]
      ])));
      $this->http->append(new Response(200, [], json_encode(["refunds" => [["transaction_id" => "re_1"]]])));
      $this->http->append(new Response(200, [], json_encode(["refund" => ["transaction_id" => "re_1"]])));

      $created = $this->client->createPaymentRefund("conn-2", "pay_1", [
        "transaction_id" => "re_1", "amount" => "20.00", "currency_code" => "USD",
        "paid_at" => "2026-11-11T12:00:00Z", "payout_id" => "po_2",
      ]);
      $listed = $this->client->getPaymentRefunds("conn-2", "pay_1");
      $this->client->deletePaymentRefund("conn-2", "pay_1", "re_1");

      $this->assertSame('/connections/conn-2/payments/pay_1/refunds', $this->history[0]['request']->getUri()->getPath());
      $this->assertSame('/connections/conn-2/payments/pay_1/refunds/re_1', $this->history[2]['request']->getUri()->getPath());
      $this->assertSame('DELETE', $this->history[2]['request']->getMethod());
      $this->assertSame('pay_1', $created->transaction_reference_id);
      $this->assertSame('re_1', $listed[0]->transaction_id);
    }

    public function testRevokeApiKey()
    {
      $this->http->append(new Response(200, [], json_encode(["api_key" => ["revoked" => true]])));

      $response = $this->client->revokeApiKey();

      $request = reset($this->history)['request'];
      $this->assertSame('DELETE', $request->getMethod());
      $this->assertSame('/api_key', $request->getUri()->getPath());
      $this->assertTrue($response->revoked);
    }
}
