<?php
namespace SellerLedger\Tests\specs;

use GuzzleHttp\Psr7\Request;
use GuzzleHttp\Psr7\Response;
use SellerLedger\Tests\SellerLedgerTestBase;

class CategoryTest extends SellerLedgerTestBase
{
    public function testCategories()
    {
      $this->http->append(new Response(200, [], file_get_contents(__DIR__ . "/../fixtures/categories.json")));

      $response = $this->client->getCategories();

      $this->assertCount(1, $this->history);

      $request = reset($this->history)['request'];
      $this->assertSame('GET', $request->getMethod());
      $this->assertSame('/categories', $request->getUri()->getPath());

      $this->assertJsonStringEqualsJsonFile(__DIR__ . '/../fixtures/categories.json', json_encode([
          "categories" => $response
      ]));
    }

    public function testCategoriesTakeParameters()
    {
      $this->http->append(new Response(200, [], json_encode(["categories" => []])));

      $this->client->getCategories(["per_page" => 100, "types" => ["expense", "income"]]);

      $request = reset($this->history)['request'];
      parse_str($request->getUri()->getQuery(), $query);
      $this->assertSame("100", $query["per_page"]);
      $this->assertSame(["expense", "income"], $query["types"]);
    }
}
