<?php

namespace Luno\Test;

use GuzzleHttp\Client as HttpClient;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Response;
use Luno;

class ClientTest extends \PHPUnit\Framework\TestCase
{
  protected function clientWith(string $body): Luno\Client
  {
    $handler = HandlerStack::create(new MockHandler([new Response(200, [], $body)]));
    $client = new Luno\Client();
    $client->setClient(new HttpClient(['handler' => $handler]));
    return $client;
  }

  protected function clientWithHistory(string $body, array &$history): Luno\Client
  {
    $stack = HandlerStack::create(new MockHandler([new Response(200, [], $body)]));
    $stack->push(Middleware::history($history));
    $client = new Luno\Client();
    $client->setClient(new HttpClient(['handler' => $stack]));
    return $client;
  }

  public function testListBeneficiaries()
  {
    $client = $this->clientWith('{"beneficiaries":[{"id":"1","bank_name":"ABC"}]}');
    $res = $client->ListBeneficiaries(new Luno\Request\ListBeneficiaries);
    $this->assertInstanceOf(Luno\Response\ListBeneficiaries::class, $res);
    $this->assertCount(1, $res->getBeneficiaries());
  }

  public function testGetBalancesAccountTypeFilter()
  {
    $client = $this->clientWith('{"balance":[{"account_id":"1","account_type":"SPOT","asset":"XBT"}]}');
    $req = new Luno\Request\GetBalances;
    $req->setAccountType(['SPOT', 'SPOT_MARGIN']);
    $this->assertSame(['SPOT', 'SPOT_MARGIN'], $req->getAccountType());
    $res = $client->GetBalances($req);
    $this->assertSame('SPOT', $res->getBalance()[0]->getAccountType());
  }

  public function testCreateAccountAccountType()
  {
    $req = new Luno\Request\CreateAccount;
    $req->setAccountType('SPOT');
    $this->assertSame('SPOT', $req->getAccountType());
  }

  public function testArrayQueryParamsRepeatKey()
  {
    $history = [];
    $client = $this->clientWithHistory('{"balance":[]}', $history);
    $req = new Luno\Request\GetBalances;
    $req->setAccountType(['SPOT', 'SPOT_MARGIN']);
    $req->setAssets(['XBT', 'ETH']);
    $client->GetBalances($req);

    $this->assertSame(
      'account_type=SPOT&account_type=SPOT_MARGIN&assets=XBT&assets=ETH',
      $history[0]['request']->getUri()->getQuery()
    );
  }

  public function testScalarQueryParamsStillEncoded()
  {
    $history = [];
    $client = $this->clientWithHistory('{"trades":[]}', $history);
    $req = new Luno\Request\ListTrades;
    $req->setPair('XBT/ZAR');
    $client->ListTrades($req);

    $this->assertStringContainsString('pair=XBT%2FZAR', $history[0]['request']->getUri()->getQuery());
  }

  public function testLinkedUsersMapsPermissions()
  {
    $client = $this->clientWith('{"users":[{"user_id":"u1","label":"alice","permissions":["Perm_R_Balance","Perm_R_Orders"]}]}');
    $res = $client->LinkedUsers(new Luno\Request\LinkedUsers);
    $this->assertSame(['Perm_R_Balance', 'Perm_R_Orders'], $res->getUsers()[0]->getPermissions());
  }

  public function testMarketsMapsAllowedSettlementAssets()
  {
    $client = $this->clientWith('{"markets":[{"market_id":"XBTZAR","allowed_settlement_assets":["ZAR","ZARU"]}]}');
    $res = $client->Markets(new Luno\Request\Markets);
    $this->assertSame(['ZAR', 'ZARU'], $res->getMarkets()[0]->getAllowedSettlementAssets());
  }
}
