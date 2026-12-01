<?php

namespace Luno\Test;

use GuzzleHttp\Client as HttpClient;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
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
}
