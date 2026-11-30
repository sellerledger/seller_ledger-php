<?php
namespace SellerLedger;

class Client extends SellerLedger
{
  public static function withApiKey($key)
  {
    return new Client($key);
  }

  public function getAccounts()
  {
    return $this->get("accounts", [], "accounts");
  }

  public function getAccount($id, $parameters = [])
  {
    $this->throwIfNull($id, "Connection ID");
    return $this->get("accounts/" . $id, $parameters, "account");
  }

  public function getAccountEntries($id, $parameters = [])
  {
    $this->throwIfNull($id, "Connection ID");
    return $this->get("accounts/" . $id . "/entries", $parameters, "entries");
  }

  public function getAccountTransactions($id, $parameters = [])
  {
    $this->throwIfNull($id, "Connection ID");
    return $this->get("accounts/" . $id . "/transactions", $parameters, "transactions");
  }

  public function getBusiness()
  {
    return $this->get("business", [], "business");
  }

  public function getCategories($parameters = [])
  {
    return $this->get("categories", $parameters, "categories");
  }

  public function getConnections($parameters = [])
  {
    return $this->get("connections", $parameters, "connections");
  }

  public function getConnection($id, $parameters = [])
  {
    $this->throwIfNull($id, "Connection ID");
    return $this->get("connections/" . $id, $parameters, "connection");
  }

  public function createConnection($parameters = [])
  {
    return $this->post("connections", $parameters, "connection");
  }

  public function deleteConnection($id)
  {
    $this->throwIfNull($id, "Connection ID");
    return $this->delete("connections/" . $id, "connection");
  }

  public function getPayouts($connection_id, $parameters = [])
  {
    $this->throwIfNull($connection_id, "Connection ID");

    return $this->get("connections/" . $connection_id . "/payouts", $parameters, "payouts");
  }

  public function getPayout($connection_id, $id, $parameters = [])
  {
    $this->throwIfNull($connection_id, "Connection ID");
    $this->throwIfNull($id, "Payout ID");

    return $this->get("connections/" . $connection_id . "/payouts/" . $id, $parameters, "payout");
  }

  public function createPayout($connection_id, $parameters = [])
  {
    $this->throwIfNull($connection_id, "Connection ID");

    return $this->post("connections/" . $connection_id . "/payouts", $parameters, "payout");
  }

  public function updatePayout($connection_id, $id, $parameters = [])
  {
    $this->throwIfNull($connection_id, "Connection ID");
    $this->throwIfNull($id, "Payout ID");

    return $this->put("connections/" . $connection_id . "/payouts/" . $id, $parameters, "payout");
  }

  public function deletePayout($connection_id, $id)
  {
    $this->throwIfNull($connection_id, "Connection ID");
    $this->throwIfNull($id, "Payout ID");

    return $this->delete("connections/" . $connection_id . "/payouts/" . $id, "payout");
  }

  public function getPayments($connection_id, $parameters = [])
  {
    $this->throwIfNull($connection_id, "Connection ID");

    return $this->get("connections/" . $connection_id . "/payments", $parameters, "payments");
  }

  public function getPayment($connection_id, $id, $parameters = [])
  {
    $this->throwIfNull($connection_id, "Connection ID");
    $this->throwIfNull($id, "Transaction ID");

    return $this->get("connections/" . $connection_id . "/payments/" . $id, $parameters, "payment");
  }

  public function createPayment($connection_id, $parameters = [])
  {
    $this->throwIfNull($connection_id, "Connection ID");

    return $this->post("connections/" . $connection_id . "/payments", $parameters, "payment");
  }

  public function updatePayment($connection_id, $id, $parameters = [])
  {
    $this->throwIfNull($connection_id, "Connection ID");
    $this->throwIfNull($id, "Transaction ID");

    return $this->put("connections/" . $connection_id . "/payments/" . $id, $parameters, "payment");
  }

  public function deletePayment($connection_id, $id)
  {
    $this->throwIfNull($connection_id, "Connection ID");
    $this->throwIfNull($id, "Transaction ID");

    return $this->delete("connections/" . $connection_id . "/payments/" . $id, "payment");
  }

  public function getPaymentRefunds($connection_id, $payment_id, $parameters = [])
  {
    $this->throwIfNull($connection_id, "Connection ID");
    $this->throwIfNull($payment_id, "Payment ID");

    return $this->get($this->paymentRefundsPath($connection_id, $payment_id), $parameters, "refunds");
  }

  public function getPaymentRefund($connection_id, $payment_id, $id, $parameters = [])
  {
    $this->throwIfNull($connection_id, "Connection ID");
    $this->throwIfNull($payment_id, "Payment ID");
    $this->throwIfNull($id, "Transaction ID");

    return $this->get($this->paymentRefundsPath($connection_id, $payment_id) . "/" . $id, $parameters, "refund");
  }

  public function createPaymentRefund($connection_id, $payment_id, $parameters = [])
  {
    $this->throwIfNull($connection_id, "Connection ID");
    $this->throwIfNull($payment_id, "Payment ID");

    return $this->post($this->paymentRefundsPath($connection_id, $payment_id), $parameters, "refund");
  }

  public function updatePaymentRefund($connection_id, $payment_id, $id, $parameters = [])
  {
    $this->throwIfNull($connection_id, "Connection ID");
    $this->throwIfNull($payment_id, "Payment ID");
    $this->throwIfNull($id, "Transaction ID");

    return $this->put($this->paymentRefundsPath($connection_id, $payment_id) . "/" . $id, $parameters, "refund");
  }

  public function deletePaymentRefund($connection_id, $payment_id, $id)
  {
    $this->throwIfNull($connection_id, "Connection ID");
    $this->throwIfNull($payment_id, "Payment ID");
    $this->throwIfNull($id, "Transaction ID");

    return $this->delete($this->paymentRefundsPath($connection_id, $payment_id) . "/" . $id, "refund");
  }

  public function revokeApiKey()
  {
    return $this->delete("api_key", "api_key");
  }

  public function getRefunds($connection_id, $parameters = [])
  {
    $this->throwIfNull($connection_id, "Connection ID");

    return $this->get(
      "connections/" . $connection_id . "/refunds",
      $parameters,
      "transactions"
    );
  }

  public function getRefund($connection_id, $id, $parameters = [])
  {
    $this->throwIfNull($connection_id, "Connection ID");
    $this->throwIfNull($id, "Transaction ID");

    return $this->get(
      "connections/" . $connection_id . "/refunds/" . $id,
      $parameters,
      "transaction"
    );
  }

  public function createRefund($connection_id, $parameters = [])
  {
    $this->throwIfNull($connection_id, "Connection ID");

    return $this->post("connections/" . $connection_id . "/refunds", $parameters, "transaction");
  }

  public function updateRefund($connection_id, $id, $parameters = [])
  {
    $this->throwIfNull($connection_id, "Connection ID");
    $this->throwIfNull($id, "Transaction ID");

    return $this->put("connections/" . $connection_id . "/refunds/" . $id, $parameters, "transaction");
  }

  public function deleteRefund($connection_id, $id)
  {
    $this->throwIfNull($connection_id, "Connection ID");
    $this->throwIfNull($id, "Transaction ID");

    return $this->delete("connections/" . $connection_id . "/refunds/" . $id, "transaction");
  }

  public function getOrders($connection_id, $parameters = [])
  {
    $this->throwIfNull($connection_id, "Connection ID");

    return $this->get(
      "connections/" . $connection_id . "/orders",
      $parameters,
      "transactions"
    );
  }

  public function getOrder($connection_id, $id, $parameters = [])
  {
    $this->throwIfNull($connection_id, "Connection ID");
    $this->throwIfNull($id, "Transaction ID");

    return $this->get(
      "connections/" . $connection_id . "/orders/" . $id,
      $parameters,
      "transaction"
    );
  }

  public function createOrder($connection_id, $parameters = [])
  {
    $this->throwIfNull($connection_id, "Connection ID");

    return $this->post("connections/" . $connection_id . "/orders", $parameters, "transaction");
  }

  public function updateOrder($connection_id, $id, $parameters = [])
  {
    $this->throwIfNull($connection_id, "Connection ID");
    $this->throwIfNull($id, "Transaction ID");

    return $this->put("connections/" . $connection_id . "/orders/" . $id, $parameters, "transaction");
  }

  public function deleteOrder($connection_id, $id)
  {
    $this->throwIfNull($connection_id, "Connection ID");
    $this->throwIfNull($id, "Transaction ID");

    return $this->delete("connections/" . $connection_id . "/orders/" . $id, "transaction");
  }

  public function getTransactions($parameters = [])
  {
    return $this->get("transactions", $parameters, "transactions");
  }

  public function getTransaction($id, $parameters = [])
  {
    $this->throwIfNull($id, "Transaction ID");
    return $this->get("transactions/" . $id, $parameters, "transaction");
  }

  public function createTransaction($parameters = [])
  {
    return $this->post("transactions", $parameters, "transaction");
  }

  public function updateTransaction($id, $parameters = [])
  {
    $this->throwIfNull($id, "Transaction ID");

    return $this->put("transactions/" . $id, $parameters, "transaction");
  }

  public function deleteTransaction($id)
  {
    $this->throwIfNull($id, "Transaction ID");

    return $this->delete("transactions/" . $id, "transaction");
  }

  public function getMileageExpenses($parameters = [])
  {
    return $this->get("mileage_expenses", $parameters, "mileage_expenses");
  }

  public function getMileageExpense($id, $parameters = [])
  {
    $this->throwIfNull($id, "Expense ID");
    return $this->get("mileage_expense/" . $id, $parameters, "mileage_expense");
  }

  public function createMileageExpense($parameters = [])
  {
    return $this->post("mileage_expense", $parameters, "mileage_expense");
  }

  public function updateMileageExpense($id, $parameters = [])
  {
    $this->throwIfNull($id, "Transaction ID");
    return $this->put("mileage_expense/" . $id, $parameters, "mileage_expense");
  }

  public function deleteMileageTransaction($id)
  {
    return $this->delete("mileage_expense/" . $id, "mileage_expense");
  }

  public function getInventoryPurchases($parameters = [])
  {
    return $this->get("inventory/purchases", $parameters, "purchases"); 
  }

  public function getInventoryPurchase($id, $parameters = [])
  {
    $this->throwIfNull($id, "Purchase ID");
    return $this->get("inventory/purchases/" . $id, $parameters, "purchase"); 
  }

  public function createInventoryPurchase($parameters = [])
  {
    return $this->post("inventory/purchases", $parameters, "purchase");
  }

  public function updateInventoryPurchase($id, $parameters = [])
  {
    $this->throwIfNull($id, "Purchase ID");
    return $this->put("inventory/purchases/" . $id, $parameters, "purchase");
  }

  public function deleteInventoryPurchase($id)
  {
    $this->throwIfNull($id, "Purchase ID");
    return $this->delete("inventory/purchases/" . $id, "purchase");
  }

  public function calculateSalesTax($parameters = [], $options = [])
  {
    return $this->post("sales-tax/calculate", $parameters, "tax", $options);
  }

  public function getSalesTaxNexus($parameters = [])
  {
    return $this->get("sales-tax/nexus", $parameters, "nexus");
  }

  private function get($path, $parameters, $property)
  {
    if ($parameters != []) {
      $response = $this->client->get($path, ["query" => $this->queryString($parameters)]);
    } else {
      $response = $this->client->get($path);
    }

    return $this->decodeBody($response, $property);
  }

  private function post($path, $parameters, $property, $options = [])
  {
    $response = $this->client->post($path, array_merge(["body" => json_encode($parameters)], $options));
    return $this->decodeBody($response, $property);
  }

  private function put($path, $parameters, $property)
  {
    $response = $this->client->put($path, ["body" => json_encode($parameters)]);
    return $this->decodeBody($response, $property);
  }

  private function delete($path, $property)
  {
    $response = $this->client->delete($path);
    return $this->decodeBody($response, $property);
  }

  private function decodeBody($response, $property)
  {
    $body = json_decode($response->getBody());
    return is_object($body) && isset($body->$property) ? $body->$property : null;
  }

  private function queryString($parameters)
  {
    return preg_replace('/%5B\d+%5D=/', '%5B%5D=', http_build_query($parameters, '', '&', PHP_QUERY_RFC3986));
  }

  private function paymentRefundsPath($connection_id, $payment_id)
  {
    return "connections/" . $connection_id . "/payments/" . $payment_id . "/refunds";
  }

  private function throwIfNull($var, $name)
  {
    if (is_null($var)) { throw new \Exception($name . " must not be null."); }
  }
}
